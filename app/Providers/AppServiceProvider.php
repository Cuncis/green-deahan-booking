<?php

namespace App\Providers;

use App\Models\Tenant;
use App\Models\User;
use App\Services\ChatbotService;
use App\Services\PengaturanDoku;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Spatie\SuspiciousLogin\Facades\SuspiciousLogin;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Supaya resources/views/layouts/*.blade.php bisa dipakai sebagai
        // <x-layouts.nama>, bukan cuma lewat @extends/@include klasik.
        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');

        // Kredensial dan mode DOKU dari menu superadmin "Pembayaran DOKU" menimpa .env.
        // Dibungkus try: saat migrasi pertama atau tanpa database, .env tetap dipakai.
        try {
            app(PengaturanDoku::class)->terapkan();
        } catch (\Throwable) {
            // Tabel pengaturan belum ada: biarkan config dari .env.
        }

        // Di belakang load balancer/proxy (Nginx, Laravel Cloud, dst), request
        // yang sampai ke aplikasi biasanya sudah http meski customer mengakses
        // https, jadi URL::forceScheme mencegah asset()/route() menghasilkan
        // link http:// yang salah di production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Dashboard Pulse (/pulse) hanya untuk superadmin. Tamu otomatis ditolak
        // karena parameter pengguna tidak boleh null.
        Gate::define('viewPulse', fn (User $user) => (bool) $user->is_superadmin);

        $this->registerRateLimiters();
        $this->registerLoginAttemptProperties();
    }

    /**
     * Every recorded login attempt (spatie/laravel-suspicious-login) stores the
     * domain it came from and, on a tenant domain, that tenant's id, so the
     * Keamanan Login page can show and filter by business. Login routes skip
     * IdentifikasiTenant, so the tenant is looked up from the host here.
     */
    private function registerLoginAttemptProperties(): void
    {
        SuspiciousLogin::addPropertiesUsing(function (Request $request, ?Authenticatable $user): array {
            $host = $request->getHost();

            $tenantId = Tenant::query()
                ->where(fn ($query) => $query->where('domain', $host)->orWhere('custom_domain', $host))
                ->value('id');

            return array_filter(['tenant_id' => $tenantId, 'host' => $host], fn (mixed $value) => $value !== null);
        });
    }

    /**
     * Rate limit khusus endpoint booking publik (routes/api.php), supaya
     * satu IP tidak bisa spam cek slot atau coba booking berkali-kali.
     * Response saat kena limit sengaja JSON berbahasa Indonesia karena
     * endpoint ini dipanggil dari halaman booking (fetch/AJAX), bukan
     * dibuka langsung di browser.
     */
    private function registerRateLimiters(): void
    {
        RateLimiter::for('booking-slot', fn (Request $request) => Limit::perMinute(60)
            ->by($request->ip())
            ->response(fn (Request $request, array $headers) => response()->json([
                'message' => 'Terlalu banyak permintaan, coba lagi sebentar lagi.',
            ], 429, $headers)));

        RateLimiter::for('booking-hold', fn (Request $request) => Limit::perMinute(10)
            ->by($request->ip())
            ->response(fn (Request $request, array $headers) => response()->json([
                'message' => 'Terlalu banyak percobaan pilih jam, tunggu sebentar sebelum coba lagi.',
            ], 429, $headers)));

        // Checkout toko membuat pesanan dan halaman pembayaran DOKU: batasi per IP.
        // Tarif ongkir memanggil API Biteship: batasi per IP.
        RateLimiter::for('ongkir-toko', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        // Menebak kode promo: ketat supaya kode tidak bisa dicari dengan coba-coba.
        RateLimiter::for('promo-toko', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        RateLimiter::for('checkout-toko', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // Chatbot memanggil AI berbayar. Batas harian dihitung di ChatbotService.
        RateLimiter::for('chatbot', fn (Request $request) => config('chatbot.aktif')
            ? Limit::perMinute((int) config('chatbot.per_menit'))
                ->by(ChatbotService::hashPengunjung($request))
                ->response(fn (Request $request, array $headers) => response()->json([
                    'error' => 'terlalu_cepat',
                    'message' => 'Terlalu banyak pertanyaan sekaligus, tunggu sebentar sebelum bertanya lagi.',
                ], 429, $headers))
            : Limit::none());

        RateLimiter::for('booking-store', fn (Request $request) => Limit::perMinute(5)
            ->by($request->ip())
            ->response(fn (Request $request, array $headers) => response()->json([
                'message' => 'Terlalu banyak percobaan booking, tunggu sebentar sebelum coba lagi.',
            ], 429, $headers)));
    }
}
