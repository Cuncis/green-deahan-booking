<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Tenant;
use App\Services\FotoUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SettingsAdminController extends Controller
{
    public function __construct(private readonly FotoUploadService $fotoUploadService) {}

    public function show(): Response
    {
        $tenant = app('tenant');
        $jam = fn (?string $nilai) => $nilai ? substr($nilai, 0, 5) : '';

        return Inertia::render('admin/Pengaturan', [
            'profil' => [
                'nama_bisnis' => $tenant->nama_bisnis,
                'whatsapp_admin' => $tenant->whatsapp_admin,
                'email_admin' => $tenant->email_admin,
                'warna_utama' => $tenant->warna_utama ?: Tenant::WARNA_BAWAAN,
                // null = masih memakai warna sendiri dari sebelum ada tema.
                'tema_warna' => $tenant->tema_warna ?? (strcasecmp($tenant->warna_utama ?: Tenant::WARNA_BAWAAN, Tenant::WARNA_BAWAAN) === 0 ? 'bawaan' : null),
                'warna_logo' => $tenant->warna_logo,
                'logoUrl' => $tenant->logo_url,
                'logoSiapPakai' => $tenant->logoSiapPakai(),
            ],
            'halaman' => [
                'deskripsi' => $tenant->deskripsi ?? '',
                'email_publik' => $tenant->email_publik ?? '',
                'sosial_media' => collect(Tenant::SOSIAL_MEDIA)
                    ->map(fn (string $label, string $kunci) => $tenant->sosial_media[$kunci] ?? '')
                    ->all(),
                'fasilitas' => array_values(array_intersect(array_keys(Tenant::DAFTAR_FASILITAS), $tenant->fasilitas ?? [])),
                'syarat_ketentuan' => $tenant->syarat_ketentuan ?? '',
                'kebijakan_pembatalan' => $tenant->kebijakan_pembatalan ?? '',
            ],
            'pilihanLogo' => collect(Tenant::LOGO_SIAP_PAKAI)
                ->map(fn (string $label, string $kunci) => ['kunci' => $kunci, 'label' => $label, 'url' => Tenant::alamatLogoSiapPakai($kunci)])
                ->values()
                ->all(),
            'pilihanFasilitas' => collect(Tenant::DAFTAR_FASILITAS)
                ->map(fn (string $label, string $kunci) => ['kunci' => $kunci, 'label' => $label])
                ->values()
                ->all(),
            'pilihanSosialMedia' => collect(Tenant::SOSIAL_MEDIA)
                ->map(fn (string $label, string $kunci) => ['kunci' => $kunci, 'label' => $label])
                ->values()
                ->all(),
            'multiCabang' => $tenant->punyaFitur('multi_cabang'),
            'cabang' => Cabang::where('tenant_id', $tenant->id)->orderBy('nama_cabang')->get()
                ->map(fn (Cabang $cabang) => [
                    'id' => $cabang->id,
                    'nama_cabang' => $cabang->nama_cabang,
                    'alamat' => $cabang->alamat,
                    'kota' => $cabang->kota,
                    'jam_buka' => $jam($cabang->jam_buka),
                    'jam_tutup' => $jam($cabang->jam_tutup),
                ])->all(),
            'pilihanTema' => array_map(strval(...), array_keys(config('tema_warna'))),
            'contohUrl' => route('admin.pengaturan.contoh', absolute: false),
            'simpanUrl' => route('admin.pengaturan.update'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $tenant = app('tenant');

        $data = $request->validate([
            'nama_bisnis' => ['required', 'string', 'max:150'],
            'whatsapp_admin' => ['required', 'string', 'max:20'],
            'email_admin' => ['nullable', 'email', 'max:255'],
            // Kosong = tema tidak diubah. 'bawaan' = tampilan gelap standar.
            'tema_warna' => ['nullable', 'string', Rule::in(['bawaan', ...array_keys(config('tema_warna'))])],
            // Kosong = logo mengikuti tema.
            'warna_logo' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo' => ['nullable', 'image', 'max:2048'],
            // 'huruf' = tanpa logo, halaman booking menampilkan huruf awal nama bisnis.
            'logo_siap_pakai' => ['nullable', 'string', Rule::in(['huruf', ...array_keys(Tenant::LOGO_SIAP_PAKAI)])],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'email_publik' => ['nullable', 'email', 'max:255'],
            'sosial_media' => ['nullable', 'array'],
            'sosial_media.*' => ['nullable', 'url:https,http', 'max:255'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['string', Rule::in(array_keys(Tenant::DAFTAR_FASILITAS))],
            'syarat_ketentuan' => ['nullable', 'string', 'max:5000'],
            'kebijakan_pembatalan' => ['nullable', 'string', 'max:5000'],
        ]);

        // Data cabang divalidasi sebelum apa pun disimpan, supaya tidak ada simpan setengah jalan.
        $multiCabang = $tenant->punyaFitur('multi_cabang');
        $dataCabang = $multiCabang ? $this->validasiSemuaCabang($request) : $this->validasiCabangDefault($request);

        $sosialMedia = collect(Tenant::SOSIAL_MEDIA)
            ->map(fn (string $label, string $kunci) => trim((string) ($data['sosial_media'][$kunci] ?? '')))
            ->filter()
            ->all();

        $tenant->update([
            'nama_bisnis' => $data['nama_bisnis'],
            'whatsapp_admin' => $data['whatsapp_admin'],
            'email_admin' => $data['email_admin'] ?? null,
            ...match ($data['tema_warna'] ?? null) {
                null => [],
                'bawaan' => ['tema_warna' => null, 'warna_utama' => Tenant::WARNA_BAWAAN],
                default => ['tema_warna' => $data['tema_warna']],
            },
            'warna_logo' => array_key_exists('warna_logo', $data) ? $data['warna_logo'] : $tenant->warna_logo,
            'deskripsi' => $data['deskripsi'] ?? null,
            'email_publik' => $data['email_publik'] ?? null,
            'sosial_media' => $sosialMedia ?: null,
            'fasilitas' => array_values(array_unique($data['fasilitas'] ?? [])) ?: null,
            'syarat_ketentuan' => $data['syarat_ketentuan'] ?? null,
            'kebijakan_pembatalan' => $data['kebijakan_pembatalan'] ?? null,
        ]);

        if ($request->hasFile('logo')) {
            $this->fotoUploadService->hapus($tenant->logo_url);
            $tenant->update(['logo_url' => $this->fotoUploadService->simpan($request->file('logo'), 'logo')]);
        } elseif ($pilihanLogo = $data['logo_siap_pakai'] ?? null) {
            $this->fotoUploadService->hapus($tenant->logo_url);
            $tenant->update(['logo_url' => $pilihanLogo === 'huruf' ? null : Tenant::alamatLogoSiapPakai($pilihanLogo)]);
        }

        if ($multiCabang) {
            foreach ($dataCabang['cabang'] as $cabangId => $fields) {
                Cabang::where('tenant_id', $tenant->id)->where('id', $cabangId)->update($fields);
            }
        } else {
            // alamat dan kota wajib di tabel cabang, jadi isian kosong tidak menimpa nilai lama.
            Cabang::where('tenant_id', $tenant->id)->first()?->update(array_filter($dataCabang, fn ($nilai) => $nilai !== null && $nilai !== ''));
        }

        return redirect()->route('admin.pengaturan')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * @return array{alamat?: string|null, kota?: string|null, jam_buka: string, jam_tutup: string}
     */
    private function validasiCabangDefault(Request $request): array
    {
        return $request->validate([
            'alamat' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:100'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
        ]);
    }

    /**
     * @return array{cabang: array<int|string, array<string, string>>}
     */
    private function validasiSemuaCabang(Request $request): array
    {
        return $request->validate([
            'cabang' => ['required', 'array'],
            'cabang.*.nama_cabang' => ['required', 'string', 'max:150'],
            'cabang.*.alamat' => ['required', 'string', 'max:255'],
            'cabang.*.kota' => ['required', 'string', 'max:100'],
            'cabang.*.jam_buka' => ['required', 'date_format:H:i'],
            'cabang.*.jam_tutup' => ['required', 'date_format:H:i', 'after:cabang.*.jam_buka'],
        ]);
    }
}
