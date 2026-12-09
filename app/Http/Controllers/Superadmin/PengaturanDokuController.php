<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Services\BypassBayarToko;
use App\Services\PengaturanDoku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Menu superadmin "Pembayaran DOKU": kredensial sandbox dan produksi, uji
 * koneksi, dan pindah mode. Berlaku untuk toko, booking tenant, dan tagihan
 * tenant sekaligus (satu akun DOKU).
 */
class PengaturanDokuController extends Controller
{
    public function __construct(private readonly PengaturanDoku $pengaturan) {}

    public function edit(BypassBayarToko $bypass): Response
    {
        return Inertia::render('superadmin/PengaturanDoku', [
            'mode' => $this->modeAktif(),
            'sumber' => $this->pengaturan->sudahDiatur() ? 'halaman' : 'env',
            'lingkungan' => collect([PengaturanDoku::MODE_SANDBOX, PengaturanDoku::MODE_PRODUKSI])->mapWithKeys(function (string $nama) {
                $kredensial = $this->pengaturan->kredensial($nama);

                return [$nama => [
                    'label' => $this->pengaturan->label($nama),
                    'baseUrl' => $kredensial['base_url'],
                    'clientId' => $kredensial['client_id'],
                    'kunciTerisi' => $kredensial['secret_key'] !== '',
                    'kunciAkhir' => $kredensial['secret_key'] !== '' ? mb_substr($kredensial['secret_key'], -4) : null,
                    'sumberKunci' => $kredensial['sumber'],
                ]];
            })->all(),
            'notifikasiUrl' => route('webhook.pembayaran'),
            'bypassAktif' => $bypass->aktif(),
            'url' => [
                'simpan' => route('superadmin.doku.simpan'),
                'mode' => route('superadmin.doku.mode'),
                'uji' => route('superadmin.doku.uji'),
            ],
        ]);
    }

    /**
     * Simpan kredensial. Mode tidak berubah di sini (pakai tombol pindah mode).
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sandbox_client_id' => ['nullable', 'string', 'max:200'],
            'sandbox_secret_key' => ['nullable', 'string', 'max:2000'],
            'production_client_id' => ['nullable', 'string', 'max:200'],
            'production_secret_key' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'sandbox_client_id' => 'Client ID sandbox',
            'sandbox_secret_key' => 'Secret Key sandbox',
            'production_client_id' => 'Client ID produksi',
            'production_secret_key' => 'Secret Key produksi',
        ]);

        // Produksi sedang aktif: kredensial produksi yang diganti diuji dulu, supaya salah ketik tidak langsung mematikan semua pembayaran.
        if ($this->modeAktif() === PengaturanDoku::MODE_PRODUKSI && $this->kredensialProduksiBerubah($data)) {
            $uji = $this->pengaturan->uji(PengaturanDoku::MODE_PRODUKSI, [
                'client_id' => $data['production_client_id'] ?? null,
                'secret_key' => $data['production_secret_key'] ?? null,
            ]);

            if (! $uji['berhasil']) {
                return back()->with('error', 'Kredensial produksi tidak disimpan: '.$uji['pesan']);
            }
        }

        // Halaman pertama kali disimpan: kunci mode dan kredensial .env yang sedang berlaku supaya tidak berubah diam-diam.
        if (! $this->pengaturan->sudahDiatur()) {
            $data['mode'] = $this->modeAktif();
            $data = $this->lengkapiDariEnv($data);
        }

        $this->pengaturan->simpan($data);
        $this->muatUlangWorker();

        return back()->with('success', 'Pengaturan DOKU disimpan.');
    }

    /**
     * Pindah sandbox <-> produksi. Ke produksi wajib sudah ada kredensial
     * produksi yang lolos uji koneksi.
     */
    public function mode(Request $request): RedirectResponse
    {
        $mode = $request->validate(['mode' => ['required', Rule::in([PengaturanDoku::MODE_SANDBOX, PengaturanDoku::MODE_PRODUKSI])]])['mode'];

        if ($mode === PengaturanDoku::MODE_PRODUKSI) {
            $uji = $this->pengaturan->uji(PengaturanDoku::MODE_PRODUKSI);

            if (! $uji['berhasil']) {
                return back()->with('error', 'Belum bisa pindah ke produksi: '.$uji['pesan']);
            }
        }

        $data = ['mode' => $mode];

        // Simpan juga kredensial .env supaya tidak hilang setelah halaman mengambil alih.
        if (! $this->pengaturan->sudahDiatur()) {
            $data = $this->lengkapiDariEnv($data);
        }

        $this->pengaturan->simpan($data);
        $this->muatUlangWorker();

        return back()->with('success', $mode === PengaturanDoku::MODE_PRODUKSI
            ? 'DOKU sekarang di mode PRODUKSI. Pembayaran pelanggan memakai uang sungguhan.'
            : 'DOKU kembali ke mode sandbox. Pembayaran hanya uji coba.');
    }

    public function uji(Request $request): RedirectResponse
    {
        $mode = $request->validate(['mode' => ['required', Rule::in([PengaturanDoku::MODE_SANDBOX, PengaturanDoku::MODE_PRODUKSI])]])['mode'];
        $hasil = $this->pengaturan->uji($mode);

        return back()->with($hasil['berhasil'] ? 'success' : 'error', $hasil['pesan']);
    }

    /**
     * @param  array<string, string|null>  $data
     */
    private function kredensialProduksiBerubah(array $data): bool
    {
        $sekarang = $this->pengaturan->kredensial(PengaturanDoku::MODE_PRODUKSI);
        $clientIdBaru = trim((string) ($data['production_client_id'] ?? ''));

        return trim((string) ($data['production_secret_key'] ?? '')) !== ''
            || ($clientIdBaru !== '' && $clientIdBaru !== $sekarang['client_id']);
    }

    private function modeAktif(): string
    {
        return (string) config('doku.env') === PengaturanDoku::MODE_PRODUKSI ? PengaturanDoku::MODE_PRODUKSI : PengaturanDoku::MODE_SANDBOX;
    }

    /**
     * Isi kredensial mode .env yang belum diketik di form.
     *
     * @param  array<string, string|null>  $data
     * @return array<string, string|null>
     */
    private function lengkapiDariEnv(array $data): array
    {
        $modeEnv = (string) config('doku.dari_env.env');

        foreach (['client_id', 'secret_key'] as $kolom) {
            $nilaiEnv = (string) config("doku.dari_env.{$kolom}");

            if (($data["{$modeEnv}_{$kolom}"] ?? '') === '' && $nilaiEnv !== '') {
                $data["{$modeEnv}_{$kolom}"] = $nilaiEnv;
            }
        }

        return $data;
    }

    /**
     * Worker antrean membaca config sekali saat mulai; minta mereka mulai
     * ulang supaya job pembayaran memakai pengaturan baru.
     */
    private function muatUlangWorker(): void
    {
        Artisan::call('queue:restart');
    }
}
