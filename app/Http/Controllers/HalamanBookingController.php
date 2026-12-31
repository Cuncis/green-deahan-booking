<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Lapangan;
use App\Models\Tenant;
use App\Models\Ulasan;
use App\Services\HargaBookingService;
use App\Services\SlotBookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Halaman booking customer di domain tenant (React,
 * resources/js/booking/pages/Booking.tsx). Semua aksi lewat API
 * BookingController, lihat SlotBookingService dan HargaBookingService.
 */
class HalamanBookingController extends Controller
{
    public const HARI_DITAMPILKAN = 7;

    public function __construct(private readonly HargaBookingService $hargaBooking) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Booking', $this->dataHalaman($request));
    }

    /**
     * Contoh halaman booking untuk admin tenant (tombol Lihat contoh di Pengaturan).
     * Datanya milik tenant sendiri, bagian yang kosong diisi contoh di
     * browser, lihat resources/js/booking/lib/contoh.ts.
     */
    public function contoh(Request $request): Response
    {
        return Inertia::render('Contoh', [...$this->dataHalaman($request), 'kodeBookingKembali' => null]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataHalaman(Request $request): array
    {
        $tenant = app('tenant');

        $lapangan = Lapangan::with('cabang')
            ->where('tenant_id', $tenant->id)
            ->where('status_aktif', true)
            ->orderBy('nama')
            ->get();

        $lapanganAktif = $lapangan->firstWhere('id', (int) $request->query('lapangan')) ?? $lapangan->first();

        $multiCabang = $tenant->punyaFitur('multi_cabang');
        $hariIni = SlotBookingService::hariIni();

        return [
            'bisnis' => [
                'nama' => $tenant->nama_bisnis,
                'logoUrl' => $tenant->logo_url,
                'logoSimbol' => $tenant->logoSiapPakai() !== null,
                'tema' => $tenant->tema_warna,
                'warnaUtama' => $tenant->warna_utama ?: Tenant::WARNA_BAWAAN,
                'warnaLogo' => $tenant->warna_logo,
                'whatsapp' => $tenant->whatsapp_admin ? preg_replace('/\D/', '', $tenant->whatsapp_admin) : null,
                'deskripsi' => $tenant->deskripsi,
                'email' => $tenant->email_publik,
                'sosialMedia' => collect(Tenant::SOSIAL_MEDIA)
                    ->map(fn (string $label, string $kunci) => $tenant->sosial_media[$kunci] ?? null)
                    ->filter()
                    ->all(),
            ],
            'fasilitas' => collect(Tenant::DAFTAR_FASILITAS)
                ->only($tenant->fasilitas ?? [])
                ->map(fn (string $label, string $kunci) => ['kunci' => $kunci, 'label' => $label])
                ->values()
                ->all(),
            'lokasi' => $this->lokasi($tenant, $lapangan, $multiCabang),
            'ulasan' => $tenant->punyaFitur('rating_ulasan') ? $this->ulasan($tenant) : null,
            'dokumen' => [
                'syarat' => $tenant->syarat_ketentuan,
                'pembatalan' => $tenant->kebijakan_pembatalan,
            ],
            'fitur' => [
                'multiCabang' => $multiCabang,
                'kodePromo' => $tenant->punyaFitur('kode_promo'),
                'membership' => $tenant->punyaFitur('sistem_membership'),
                'reminder' => $tenant->punyaFitur('reminder_otomatis'),
                'tipePembayaran' => $this->hargaBooking->tipePembayaranTersedia($tenant),
            ],
            'cabang' => $multiCabang
                ? Cabang::where('tenant_id', $tenant->id)->where('status_aktif', true)->orderBy('nama_cabang')->get()
                    ->filter(fn (Cabang $cabang) => $lapangan->contains('cabang_id', $cabang->id))
                    ->map(fn (Cabang $cabang) => ['id' => $cabang->id, 'nama' => $cabang->nama_cabang])
                    ->values()
                    ->all()
                : [],
            'lapangan' => $lapangan->map(fn (Lapangan $item) => [
                'id' => $item->id,
                'nama' => $item->nama,
                'jenis' => $item->jenis_olahraga,
                'hargaPerJam' => (int) $item->harga_per_jam,
                'fotoUrl' => $item->foto_url,
                'cabangId' => $item->cabang_id,
                'alamat' => $item->cabang?->alamat,
                'jamBuka' => $item->cabang ? substr($item->cabang->jam_buka, 0, 5) : null,
                'jamTutup' => $item->cabang ? substr($item->cabang->jam_tutup, 0, 5) : null,
            ])->values()->all(),
            'lapanganAwal' => $lapanganAktif?->id,
            'tanggalPilihan' => collect(range(0, self::HARI_DITAMPILKAN - 1))
                ->map(fn (int $hari) => $hariIni->copy()->addDays($hari))
                ->map(fn ($tanggal) => [
                    'tanggal' => $tanggal->toDateString(),
                    'hari' => $tanggal->locale('id')->translatedFormat('D'),
                    'angka' => $tanggal->day,
                    'label' => $tanggal->locale('id')->translatedFormat('l, j F'),
                ])
                ->all(),
            'kodeBookingKembali' => is_string($request->query('kode_booking')) ? $request->query('kode_booking') : null,
            'menitHold' => SlotBookingService::MENIT_HOLD,
            'persenDp' => HargaBookingService::PERSEN_DP,
            'meta' => [
                'title' => "Booking Lapangan, {$tenant->nama_bisnis}",
                'description' => "Booking lapangan di {$tenant->nama_bisnis} secara online. Pilih jam, bayar, selesai.",
            ],
        ];
    }

    /**
     * Alamat dan jam buka untuk bagian Lokasi & kontak. Tenant multi cabang
     * menampilkan semua cabang aktif yang punya lapangan, selain itu cukup
     * cabang utamanya.
     *
     * @param  Collection<int, Lapangan>  $lapangan
     * @return list<array{id: int, nama: string, alamat: string|null, kota: string|null, lat: float|null, lng: float|null, jamBuka: string, jamTutup: string}>
     */
    private function lokasi(Tenant $tenant, Collection $lapangan, bool $multiCabang): array
    {
        $cabang = Cabang::where('tenant_id', $tenant->id)
            ->where('status_aktif', true)
            ->orderBy('nama_cabang')
            ->get()
            ->filter(fn (Cabang $item) => $lapangan->contains('cabang_id', $item->id));

        if (! $multiCabang) {
            $cabang = $cabang->take(1);
        }

        return $cabang->map(fn (Cabang $item) => [
            'id' => $item->id,
            'nama' => $item->nama_cabang,
            'alamat' => $item->alamat ?: null,
            'kota' => $item->kota ?: null,
            'lat' => $item->lat !== null ? (float) $item->lat : null,
            'lng' => $item->lng !== null ? (float) $item->lng : null,
            'jamBuka' => substr((string) $item->jam_buka, 0, 5),
            'jamTutup' => substr((string) $item->jam_tutup, 0, 5),
        ])->values()->all();
    }

    /**
     * Ulasan bagus terbaru yang ada komentarnya. Nama customer disingkat
     * (Budi S.) supaya nama lengkap dan nomor HP tidak tampil di publik.
     *
     * @return list<array{id: int, rating: int, komentar: string, nama: string}>
     */
    private function ulasan(Tenant $tenant): array
    {
        return Ulasan::with('customer:id,nama')
            ->where('tenant_id', $tenant->id)
            ->where('rating', '>=', 4)
            ->whereNotNull('komentar')
            ->whereRaw("TRIM(komentar) <> ''")
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn (Ulasan $item) => [
                'id' => $item->id,
                'rating' => $item->rating,
                'komentar' => Str::limit(trim($item->komentar), 220),
                'nama' => $this->namaSingkat($item->customer?->nama),
            ])
            ->all();
    }

    private function namaSingkat(?string $nama): string
    {
        $bagian = preg_split('/\s+/', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($bagian === []) {
            return 'Pemain';
        }

        $depan = Str::title($bagian[0]);

        return isset($bagian[1]) ? $depan.' '.Str::upper(mb_substr($bagian[1], 0, 1)).'.' : $depan;
    }
}
