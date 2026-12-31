<?php

namespace App\Http\Middleware;

use App\Models\BannerPromo;
use App\Models\Tenant;
use App\Services\KeranjangService;
use App\Services\NavigasiAdminService;
use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * Inertia untuk dua aplikasi React:
 * - halaman publik situs korporat (root view "app", CSS template Fuzio)
 * - aplikasi admin tenant + superadmin (root view "admin", Tailwind +
 *   shadcn/ui, lihat resources/js/admin/).
 * Rute yang tidak memanggil Inertia::render() tidak terpengaruh.
 */
class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     */
    protected $rootView = 'app';

    public function rootView(Request $request): string
    {
        if ($this->halamanBooking($request)) {
            return 'booking';
        }

        return $this->halamanAdmin($request) ? 'admin' : 'app';
    }

    /**
     * Halaman booking customer, termasuk contohnya di Pengaturan tenant.
     */
    private function halamanBooking(Request $request): bool
    {
        return $request->routeIs('booking.index', 'admin.pengaturan.contoh');
    }

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Banner pop-up yang sedang tayang untuk pengunjung situs korporat. `versi`
     * berubah tiap banner diedit, supaya pengunjung yang sudah menutupnya melihat
     * banner yang diperbarui.
     *
     * @return array<string, mixed>|null
     */
    private function dataBannerPromo(): ?array
    {
        $banner = BannerPromo::yangTampil();

        return $banner === null ? null : [
            'id' => $banner->id,
            'versi' => $banner->updated_at?->timestamp ?? 0,
            'judul' => $banner->judul,
            'fotoUrl' => $banner->foto_url,
            'tautan' => $banner->tautan,
            'labelTombol' => $banner->label_tombol ?: BannerPromo::LABEL_TOMBOL_BAWAAN,
            'tampilkanTombol' => $banner->tampilkan_tombol,
            'target' => $banner->target,
            'frekuensi' => $banner->frekuensi,
            'tundaDetik' => $banner->tunda_detik,
        ];
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        if ($this->halamanBooking($request)) {
            return parent::share($request);
        }

        if (! $this->halamanAdmin($request)) {
            // Situs korporat: jumlah isi keranjang toko untuk ikon di header, dan pesan flash toko.
            return [
                ...parent::share($request),
                'jumlahKeranjang' => fn () => app(KeranjangService::class)->jumlahItem(),
                // Dipakai kartu produk: object (bukan array) supaya kunci id produk tetap kunci.
                'qtyKeranjang' => fn () => (object) app(KeranjangService::class)->jumlahPerProduk(),
                'maksQtyProduk' => (int) config('toko.maks_qty_per_produk'),
                'tokoPublik' => (bool) config('toko.publik'),
                'sistemBookingPublik' => (bool) config('situs.sistem_booking_publik'),
                // Chatbot AI: null kalau dimatikan (CHATBOT_AKTIF=false).
                'chatbot' => config('chatbot.aktif') ? [
                    'maksKarakter' => (int) config('chatbot.maks_karakter'),
                    'maksPertanyaan' => (int) config('chatbot.maks_pertanyaan'),
                ] : null,
                // Pop-up promo: null kalau tidak ada banner yang sedang tayang.
                'bannerPromo' => fn () => $this->dataBannerPromo(),
                'flash' => [
                    'success' => $request->session()->get('success'),
                    'error' => $request->session()->get('error'),
                ],
            ];
        }

        $user = $request->user();
        $diSuperadmin = $request->routeIs('superadmin.*');
        $tenant = ! $diSuperadmin && app()->bound('tenant') ? app('tenant') : null;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'name' => $user->name,
                    'email' => $user->email,
                ] : null,
            ],
            'area' => $diSuperadmin ? 'superadmin' : 'admin',
            'tenant' => $tenant ? [
                'nama_bisnis' => $tenant->nama_bisnis,
                'paket' => $tenant->paket,
                'logoUrl' => $tenant->logo_url,
                'logoSimbol' => $tenant->logoSiapPakai() !== null,
                'tema' => $tenant->tema_warna,
                'warnaUtama' => $tenant->warna_utama ?: Tenant::WARNA_BAWAAN,
                'warnaLogo' => $tenant->warna_logo,
            ] : null,
            'navigasi' => fn () => $diSuperadmin
                ? app(NavigasiAdminService::class)->untukSuperadmin()
                : ($tenant ? app(NavigasiAdminService::class)->untukTenant($tenant) : []),
            // Lonceng notifikasi (error baru dan sejenisnya), hanya di area superadmin.
            'notifikasi' => fn () => $diSuperadmin && $user ? [
                'belumDibaca' => $user->unreadNotifications()->count(),
                'terbaru' => $user->notifications()->latest()->limit(8)->get()->map(fn ($notifikasi) => [
                    'id' => $notifikasi->id,
                    'judul' => (string) ($notifikasi->data['judul'] ?? 'Notifikasi'),
                    'pesan' => (string) ($notifikasi->data['pesan'] ?? ''),
                    'waktu' => $notifikasi->created_at->timezone('Asia/Jakarta')->diffForHumans(),
                    'dibaca' => $notifikasi->read_at !== null,
                    'bukaUrl' => route('superadmin.notifikasi.buka', $notifikasi->id),
                ])->all(),
                'bacaSemuaUrl' => route('superadmin.notifikasi.baca-semua'),
            ] : null,
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'invitationLink' => $request->session()->get('invitation_link'),
                'invitationTenant' => $request->session()->get('invitation_tenant'),
            ],
        ];
    }

    private function halamanAdmin(Request $request): bool
    {
        return $request->routeIs('admin.*', 'superadmin.*');
    }
}
