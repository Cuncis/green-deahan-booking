<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'nama_bisnis',
    'domain',
    'kode_pendaftaran',
    'custom_domain',
    'custom_domain_diminta',
    'paket',
    'status_aktif',
    'tanggal_mulai',
    'tanggal_berakhir',
    'dibayar_at',
    'logo_url',
    'warna_utama',
    'warna_logo',
    'tema_warna',
    'warna_aksen',
    'whatsapp_admin',
    'email_admin',
    'deskripsi',
    'email_publik',
    'sosial_media',
    'fasilitas',
    'syarat_ketentuan',
    'kebijakan_pembatalan',
])]
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    /** Aksen tampilan bawaan halaman booking. */
    public const WARNA_BAWAAN = '#3A6B4A';

    /**
     * Harga langganan tahunan per paket, dipakai TenantRegistrationController
     * untuk bikin invoice DOKU sekaligus ditampilkan di halaman /daftar dan
     * /sistem-booking, supaya tidak ada dua sumber angka yang bisa beda sendiri-sendiri.
     *
     * @var array<string, int>
     */
    public const HARGA_PAKET = [
        'basic' => 1_500_000,
        'pro' => 2_500_000,
        'premium' => 4_500_000,
    ];

    public const HARGA_ADDON_CUSTOM_DOMAIN = 250_000;

    /**
     * Fasilitas yang bisa dicentang tenant di Pengaturan dan ditampilkan di
     * halaman booking publik. Kunci disimpan di kolom `fasilitas` (JSON),
     * ikonnya ada di resources/js/booking/components/halaman/Ikon.tsx.
     *
     * @var array<string, string>
     */
    public const DAFTAR_FASILITAS = [
        'parkir' => 'Parkir luas',
        'ruang_ganti' => 'Ruang ganti',
        'toilet' => 'Toilet',
        'kamar_mandi' => 'Kamar mandi',
        'kantin' => 'Kantin',
        'musala' => 'Musala',
        'wifi' => 'Wi-Fi',
        'sewa_bola' => 'Sewa bola',
        'sewa_raket' => 'Sewa raket',
        'tribun' => 'Tribun',
        'loker' => 'Loker',
        'cctv' => 'CCTV 24 jam',
    ];

    /**
     * Logo siap pakai untuk tenant yang belum punya logo. Berkasnya di
     * public/logo-siap-pakai/{kunci}.svg: simbol satu warna yang diwarnai
     * di browser mengikuti warna utama tenant.
     *
     * @var array<string, string>
     */
    public const LOGO_SIAP_PAKAI = [
        'bola' => 'Bola',
        'kok' => 'Kok',
        'raket' => 'Raket',
        'padel' => 'Padel',
        'basket' => 'Basket',
        'voli' => 'Voli',
        'lapangan' => 'Lapangan',
        'perisai' => 'Perisai',
        'piala' => 'Piala',
        'petir' => 'Petir',
        'api' => 'Api',
        'mahkota' => 'Mahkota',
    ];

    /**
     * Akun media sosial yang bisa diisi tenant (kolom `sosial_media`, JSON).
     *
     * @var array<string, string>
     */
    public const SOSIAL_MEDIA = [
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'tiktok' => 'TikTok',
        'x' => 'X (Twitter)',
        'youtube' => 'YouTube',
    ];

    /**
     * Diskon perpanjangan tahunan dibanding harga tahun pertama, biaya
     * hosting/domain/maintenance yang lebih ringan untuk tahun berikutnya
     * (lihat teks di halaman /sistem-booking). Custom domain TIDAK ditagih ulang
     * terpisah saat perpanjangan, sudah termasuk dalam angka ini.
     */
    public const DISKON_PERPANJANGAN_PERSEN = 30;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
            'dibayar_at' => 'datetime',
            'sosial_media' => 'array',
            'fasilitas' => 'array',
        ];
    }

    public function fitur(): HasOne
    {
        return $this->hasOne(TenantFitur::class);
    }

    public function cabang(): HasMany
    {
        return $this->hasMany(Cabang::class);
    }

    public function lapangan(): HasMany
    {
        return $this->hasMany(Lapangan::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function staf(): HasMany
    {
        return $this->hasMany(Staf::class);
    }

    public function tagihanPerpanjangan(): HasMany
    {
        return $this->hasMany(TenantTagihanPerpanjangan::class);
    }

    /**
     * Alamat relatif, supaya tetap benar di domain tenant mana pun.
     */
    public static function alamatLogoSiapPakai(string $kunci): string
    {
        return "/logo-siap-pakai/{$kunci}.svg";
    }

    /**
     * Kunci logo siap pakai yang sedang dipakai, atau null kalau tenant memakai logo sendiri atau belum punya logo.
     */
    public function logoSiapPakai(): ?string
    {
        foreach (array_keys(self::LOGO_SIAP_PAKAI) as $kunci) {
            if ($this->logo_url === self::alamatLogoSiapPakai($kunci)) {
                return $kunci;
            }
        }

        return null;
    }

    public function punyaFitur(string $namaFitur): bool
    {
        return (bool) ($this->fitur?->{$namaFitur} ?? false);
    }

    public static function hitungHargaLangganan(string $paket, bool $customDomain): int
    {
        return self::HARGA_PAKET[$paket] + ($customDomain ? self::HARGA_ADDON_CUSTOM_DOMAIN : 0);
    }

    public static function hitungHargaPerpanjangan(string $paket): int
    {
        return (int) round(self::HARGA_PAKET[$paket] * (100 - self::DISKON_PERPANJANGAN_PERSEN) / 100);
    }

    /**
     * Kode referensi unik untuk mencocokkan invoice DOKU kembali ke tenant
     * ini di webhook (lihat PaymentService::createLanggananTransaction()),
     * sama seperti Booking::generateKodeBooking() tapi tanpa
     * withoutGlobalScopes() karena Tenant tidak pakai BelongsToTenant.
     */
    public static function generateKodePendaftaran(): string
    {
        do {
            $kode = 'TNT'.now()->format('ymd').strtoupper(Str::random(4));
        } while (self::where('kode_pendaftaran', $kode)->exists());

        return $kode;
    }
}
