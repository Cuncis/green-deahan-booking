<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Locale;
use Spatie\SuspiciousLogin\Enums\RiskLevel;
use Spatie\SuspiciousLogin\Models\LoginAttempt;

/**
 * Data halaman Keamanan Login (superadmin): riwayat login semua pengguna
 * platform yang dicatat dan dinilai oleh spatie/laravel-suspicious-login
 * (preset MonitorOnly, jadi hanya mencatat, tidak memblokir atau mengirim email).
 */
class KeamananLoginService
{
    public const JENIS_SEMUA = 'semua';

    public const JENIS_MENCURIGAKAN = 'mencurigakan';

    public const JENIS_RISIKO_TINGGI = 'risiko_tinggi';

    public const JENIS_GAGAL = 'gagal';

    public const JENIS_BERHASIL = 'berhasil';

    /** @var array<string, string> */
    public const PILIHAN_JENIS = [
        self::JENIS_SEMUA => 'Semua percobaan',
        self::JENIS_MENCURIGAKAN => 'Mencurigakan (sedang dan tinggi)',
        self::JENIS_RISIKO_TINGGI => 'Risiko tinggi',
        self::JENIS_GAGAL => 'Login gagal',
        self::JENIS_BERHASIL => 'Login berhasil',
    ];

    /** @var array<string, string> Nama pemeriksaan paket (nama kelas tanpa namespace) ke label Indonesia. */
    private const LABEL_PEMERIKSAAN = [
        'NewDeviceCheck' => 'Perangkat baru',
        'NewIpCheck' => 'Alamat IP baru',
        'NewCountryCheck' => 'Negara baru',
        'MultipleCountriesCheck' => 'Login dari beberapa negara dalam satu jam',
        'ImpossibleTravelCheck' => 'Pindah lokasi terlalu cepat',
        'CountryCheck' => 'Negara tidak diizinkan',
        'FailedAttemptsCheck' => 'Banyak percobaan gagal sebelumnya',
        'CredentialStuffingCheck' => 'IP ini mencoba masuk ke banyak akun',
        'UnusualTimeCheck' => 'Jam login tidak biasa',
        'SuspiciousUserAgentCheck' => 'Browser mencurigakan (skrip atau tanpa tampilan)',
        'IpReputationCheck' => 'IP bereputasi buruk',
    ];

    /** @var array<string, string> */
    private const LABEL_RISIKO = [
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
    ];

    /**
     * Percobaan login yang cocok dengan pencarian (nama atau email pengguna,
     * email yang diketik saat gagal, atau alamat IP) dan jenisnya.
     *
     * @return Builder<LoginAttempt>
     */
    public function query(string $kata, string $jenis): Builder
    {
        $query = LoginAttempt::query();

        match ($jenis) {
            self::JENIS_MENCURIGAKAN => $query->whereIn('risk_level', [RiskLevel::Medium->value, RiskLevel::High->value]),
            self::JENIS_RISIKO_TINGGI => $query->where('risk_level', RiskLevel::High->value),
            self::JENIS_GAGAL => $query->failed(),
            self::JENIS_BERHASIL => $query->where('successful', true),
            default => null,
        };

        if ($kata !== '') {
            $pola = '%'.addcslashes($kata, '%_\\').'%';

            $query->where(function (Builder $cari) use ($pola) {
                $cari->where('identifier', 'like', $pola)
                    ->orWhere('ip_address', 'like', $pola)
                    ->orWhere(function (Builder $pengguna) use ($pola) {
                        $pengguna->where('authenticatable_type', (new User)->getMorphClass())
                            ->whereIn('authenticatable_id', User::query()
                                ->where('email', 'like', $pola)
                                ->orWhere('name', 'like', $pola)
                                ->select('id'));
                    });
            });
        }

        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Angka kartu ringkasan: login berhasil dan gagal 24 jam terakhir, login
     * mencurigakan dan berisiko tinggi 7 hari terakhir.
     *
     * @return array{berhasil24Jam: int, gagal24Jam: int, mencurigakan7Hari: int, risikoTinggi7Hari: int}
     */
    public function ringkasan(): array
    {
        $sehari = now()->subDay();
        $seminggu = now()->subDays(7);

        return [
            'berhasil24Jam' => LoginAttempt::query()->since($sehari)->where('successful', true)->count(),
            'gagal24Jam' => LoginAttempt::query()->since($sehari)->failed()->count(),
            'mencurigakan7Hari' => LoginAttempt::query()->since($seminggu)->whereIn('risk_level', [RiskLevel::Medium->value, RiskLevel::High->value])->count(),
            'risikoTinggi7Hari' => LoginAttempt::query()->since($seminggu)->where('risk_level', RiskLevel::High->value)->count(),
        ];
    }

    /**
     * Satu percobaan login dalam bentuk yang siap ditampilkan.
     *
     * @param  Collection<int, string>  $namaTenant  nama bisnis per tenant_id
     * @return array{
     *     id: int,
     *     waktu: string,
     *     berhasil: bool,
     *     diblokir: bool,
     *     pengguna: array{nama: string, email: string, superadmin: bool}|null,
     *     emailDiketik: string|null,
     *     tenant: string|null,
     *     host: string|null,
     *     ip: string|null,
     *     lokasi: string|null,
     *     perangkat: string,
     *     userAgent: string|null,
     *     skor: int|null,
     *     risiko: string|null,
     *     labelRisiko: string|null,
     *     alasan: array<int, array{label: string, skor: int, catatan: string}>
     * }
     */
    public function formatEntri(LoginAttempt $attempt, Collection $namaTenant): array
    {
        $user = $attempt->authenticatable;
        $risiko = $attempt->risk_level?->value;
        $tenantId = $attempt->getProperty('tenant_id');

        return [
            'id' => $attempt->id,
            'waktu' => $attempt->created_at->locale('id')->translatedFormat('j M Y, H:i').' WIB',
            'berhasil' => $attempt->successful,
            'diblokir' => $attempt->blocked,
            'pengguna' => $user instanceof User
                ? ['nama' => $user->name, 'email' => $user->email, 'superadmin' => $user->isSuperadmin()]
                : null,
            'emailDiketik' => $attempt->identifier,
            'tenant' => $tenantId !== null ? $namaTenant->get($tenantId) : null,
            'host' => $attempt->getProperty('host'),
            'ip' => $attempt->ip_address,
            'lokasi' => $this->lokasi($attempt),
            'perangkat' => $this->perangkat($attempt->user_agent),
            'userAgent' => $attempt->user_agent,
            'skor' => $attempt->risk_score,
            'risiko' => $risiko,
            'labelRisiko' => $risiko !== null ? self::LABEL_RISIKO[$risiko] : null,
            'alasan' => array_map(fn (array $alasan) => [
                'label' => $this->labelPemeriksaan($alasan['check']),
                'skor' => (int) $alasan['score'],
                'catatan' => (string) $alasan['reason'],
            ], $attempt->reasons ?? []),
        ];
    }

    /**
     * Label Indonesia untuk pemeriksaan paket, atau nama kelasnya kalau
     * pemeriksaan itu belum dikenal (misalnya pemeriksaan buatan sendiri).
     */
    public function labelPemeriksaan(string $kelas): string
    {
        $nama = class_basename($kelas);

        return self::LABEL_PEMERIKSAAN[$nama] ?? $nama;
    }

    /**
     * Browser dan sistem operasi yang mudah dibaca, misalnya "Chrome di Windows".
     */
    public function perangkat(?string $userAgent): string
    {
        if ($userAgent === null || trim($userAgent) === '') {
            return 'Tidak diketahui';
        }

        $browser = match (true) {
            (bool) preg_match('/HeadlessChrome|PhantomJS|curl|Wget|python|Go-http-client|okhttp|Postman/i', $userAgent) => 'Skrip atau browser otomatis',
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'OPR/') => 'Opera',
            str_contains($userAgent, 'SamsungBrowser/') => 'Samsung Internet',
            str_contains($userAgent, 'Firefox/') || str_contains($userAgent, 'FxiOS/') => 'Firefox',
            str_contains($userAgent, 'Chrome/') || str_contains($userAgent, 'CriOS/') => 'Chrome',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => 'Browser lain',
        };

        $sistem = match (true) {
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'iPhone') => 'iPhone',
            str_contains($userAgent, 'iPad') => 'iPad',
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'Mac OS X') || str_contains($userAgent, 'Macintosh') => 'macOS',
            str_contains($userAgent, 'CrOS') => 'ChromeOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => null,
        };

        return $sistem !== null ? "{$browser} di {$sistem}" : $browser;
    }

    /**
     * "Kota, Negara" dari hasil MaxMind, atau null kalau lokasinya tidak
     * diketahui (IP lokal, atau database MaxMind belum dipasang).
     */
    private function lokasi(LoginAttempt $attempt): ?string
    {
        if ($attempt->country_code === null) {
            return null;
        }

        $negara = class_exists(Locale::class)
            ? (Locale::getDisplayRegion('-'.$attempt->country_code, 'id') ?: $attempt->country_code)
            : $attempt->country_code;

        return $attempt->city ? "{$attempt->city}, {$negara}" : $negara;
    }
}
