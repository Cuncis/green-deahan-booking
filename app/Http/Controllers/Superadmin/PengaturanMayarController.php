<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Services\BypassBayarToko;
use App\Services\PengaturanMayar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Menu superadmin "Pembayaran Mayar": kredensial sandbox dan produksi, uji
 * koneksi, dan pindah mode. Berlaku untuk toko dan booking tenant sekaligus
 * (satu akun Mayar).
 */
class PengaturanMayarController extends Controller
{
    public function __construct(private readonly PengaturanMayar $pengaturan) {}

    public function edit(BypassBayarToko $bypass): Response
    {
        $mode = (string) config('mayar.env') === PengaturanMayar::MODE_PRODUKSI ? PengaturanMayar::MODE_PRODUKSI : PengaturanMayar::MODE_SANDBOX;
        $simpan = $this->pengaturan->tersimpan();
        $token = (string) config('mayar.webhook_token');

        return Inertia::render('superadmin/PengaturanMayar', [
            'mode' => $mode,
            'sumber' => $this->pengaturan->sudahDiatur() ? 'halaman' : 'env',
            'lingkungan' => collect([PengaturanMayar::MODE_SANDBOX, PengaturanMayar::MODE_PRODUKSI])->mapWithKeys(function (string $nama) {
                $kredensial = $this->pengaturan->kredensial($nama);

                return [$nama => [
                    'label' => $this->pengaturan->label($nama),
                    'baseUrl' => $kredensial['base_url'],
                    'baseUrlBawaan' => PengaturanMayar::BASE_URL_BAWAAN[$nama],
                    'kunciTerisi' => $kredensial['api_key'] !== '',
                    'kunciAkhir' => $kredensial['api_key'] !== '' ? mb_substr($kredensial['api_key'], -4) : null,
                    'sumberKunci' => $kredensial['sumber'],
                    'dashboard' => $nama === PengaturanMayar::MODE_PRODUKSI ? 'https://web.mayar.id' : 'https://web.mayar.io',
                ]];
            })->all(),
            'webhook' => [
                'url' => route('webhook.pembayaran').($token !== '' ? '?token='.urlencode($token) : ''),
                'tokenTerisi' => $token !== '',
                'tokenTersimpan' => $simpan['webhook_token'] !== '',
            ],
            'bypassAktif' => $bypass->aktif(),
            'url' => [
                'simpan' => route('superadmin.mayar.simpan'),
                'mode' => route('superadmin.mayar.mode'),
                'uji' => route('superadmin.mayar.uji'),
            ],
        ]);
    }

    /**
     * Simpan kredensial. Mode tidak berubah di sini (pakai tombol pindah mode).
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sandbox_api_key' => ['nullable', 'string', 'max:2000'],
            'production_api_key' => ['nullable', 'string', 'max:2000'],
            'sandbox_base_url' => ['required', 'url:https,http', 'max:200', function (string $atribut, mixed $nilai, \Closure $gagal) {
                if (parse_url((string) $nilai, PHP_URL_HOST) === PengaturanMayar::HOST_PRODUKSI) {
                    $gagal('Alamat API sandbox tidak boleh mengarah ke server produksi (api.mayar.id).');
                }
            }],
            'production_base_url' => ['required', 'url:https', 'max:200'],
            'webhook_token' => ['nullable', 'string', 'min:16', 'max:200'],
        ], [
            'webhook_token.min' => 'Token webhook minimal 16 karakter supaya sulit ditebak.',
        ], [
            'sandbox_api_key' => 'API key sandbox',
            'production_api_key' => 'API key produksi',
            'sandbox_base_url' => 'alamat API sandbox',
            'production_base_url' => 'alamat API produksi',
        ]);

        // Halaman pertama kali disimpan: kunci mode yang sedang berlaku dari .env supaya tidak berubah diam-diam.
        if (! $this->pengaturan->sudahDiatur()) {
            $data['mode'] = (string) config('mayar.env') === PengaturanMayar::MODE_PRODUKSI ? PengaturanMayar::MODE_PRODUKSI : PengaturanMayar::MODE_SANDBOX;
            $envKey = (string) config('mayar.dari_env.api_key');
            $kunciMode = $data['mode'].'_api_key';
            if (($data[$kunciMode] ?? '') === '' && $envKey !== '') {
                $data[$kunciMode] = $envKey;
            }
        }

        $this->pengaturan->simpan($data);
        $this->muatUlangWorker();

        return back()->with('success', 'Pengaturan Mayar disimpan.');
    }

    /**
     * Pindah sandbox <-> produksi. Ke produksi wajib sudah ada API key produksi
     * yang lolos uji koneksi.
     */
    public function mode(Request $request): RedirectResponse
    {
        $mode = $request->validate(['mode' => ['required', Rule::in([PengaturanMayar::MODE_SANDBOX, PengaturanMayar::MODE_PRODUKSI])]])['mode'];

        if ($mode === PengaturanMayar::MODE_PRODUKSI) {
            $uji = $this->pengaturan->uji(PengaturanMayar::MODE_PRODUKSI);

            if (! $uji['berhasil']) {
                return back()->with('error', 'Belum bisa pindah ke produksi: '.$uji['pesan']);
            }
        }

        $data = ['mode' => $mode];
        // Simpan juga kunci .env mode lama supaya tidak hilang setelah halaman mengambil alih.
        if (! $this->pengaturan->sudahDiatur() && (string) config('mayar.dari_env.api_key') !== '') {
            $data[(string) config('mayar.dari_env.env').'_api_key'] = (string) config('mayar.dari_env.api_key');
        }

        $this->pengaturan->simpan($data);
        $this->muatUlangWorker();

        return back()->with('success', $mode === PengaturanMayar::MODE_PRODUKSI
            ? 'Mayar sekarang di mode PRODUKSI. Pembayaran pelanggan memakai uang sungguhan.'
            : 'Mayar kembali ke mode sandbox. Pembayaran hanya uji coba.');
    }

    public function uji(Request $request): RedirectResponse
    {
        $mode = $request->validate(['mode' => ['required', Rule::in([PengaturanMayar::MODE_SANDBOX, PengaturanMayar::MODE_PRODUKSI])]])['mode'];
        $hasil = $this->pengaturan->uji($mode);

        return back()->with($hasil['berhasil'] ? 'success' : 'error', $hasil['pesan']);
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
