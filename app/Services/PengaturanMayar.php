<?php

namespace App\Services;

use App\Models\PengaturanSitus;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

/**
 * Pengaturan Mayar dari halaman superadmin (menu Pembayaran Mayar): dua
 * salinan kredensial (sandbox dan produksi) plus mode yang aktif. Disimpan di
 * pengaturan_situs; API key dan token webhook dienkripsi.
 *
 * terapkan() dipanggil saat aplikasi boot dan menimpa config('mayar.*'),
 * jadi MayarService (toko) dan PaymentService (booking) ikut tanpa diubah.
 * Selama halaman belum pernah disimpan, nilai dari .env tetap dipakai.
 */
class PengaturanMayar
{
    public const MODE_SANDBOX = 'sandbox';

    public const MODE_PRODUKSI = 'production';

    public const BASE_URL_BAWAAN = [
        self::MODE_SANDBOX => 'https://api.mayar.io',
        self::MODE_PRODUKSI => 'https://api.mayar.id',
    ];

    public const HOST_PRODUKSI = 'api.mayar.id';

    private const CACHE = 'pengaturan_mayar';

    private const KUNCI = [
        'mode' => 'mayar_mode',
        'sandbox_api_key' => 'mayar_sandbox_api_key',
        'production_api_key' => 'mayar_production_api_key',
        'sandbox_base_url' => 'mayar_sandbox_base_url',
        'production_base_url' => 'mayar_production_base_url',
        'webhook_token' => 'mayar_webhook_token',
    ];

    private const RAHASIA = ['sandbox_api_key', 'production_api_key', 'webhook_token'];

    /**
     * Nilai yang tersimpan (rahasia sudah didekripsi). Kosong = belum diatur.
     *
     * @return array<string, string>
     */
    public function tersimpan(): array
    {
        $mentah = Cache::rememberForever(self::CACHE, fn () => PengaturanSitus::query()->whereIn('kunci', array_values(self::KUNCI))->pluck('nilai', 'kunci')->all());
        $hasil = [];

        foreach (self::KUNCI as $nama => $kunci) {
            $nilai = (string) ($mentah[$kunci] ?? '');

            if ($nilai !== '' && in_array($nama, self::RAHASIA, true)) {
                try {
                    $nilai = Crypt::decryptString($nilai);
                } catch (DecryptException) {
                    $nilai = '';
                }
            }

            $hasil[$nama] = $nilai;
        }

        return $hasil;
    }

    public function sudahDiatur(): bool
    {
        return $this->tersimpan()['mode'] !== '';
    }

    /**
     * Timpa config('mayar.*') dengan pengaturan dari halaman superadmin.
     * Tidak melakukan apa pun selama halaman belum pernah disimpan.
     */
    public function terapkan(): void
    {
        $simpan = $this->tersimpan();

        if (! in_array($simpan['mode'], [self::MODE_SANDBOX, self::MODE_PRODUKSI], true)) {
            return;
        }

        $mode = $simpan['mode'];

        config([
            'mayar.env' => $mode,
            'mayar.api_key' => $simpan["{$mode}_api_key"] !== '' ? $simpan["{$mode}_api_key"] : null,
            'mayar.base_url' => rtrim($simpan["{$mode}_base_url"] !== '' ? $simpan["{$mode}_base_url"] : self::BASE_URL_BAWAAN[$mode], '/'),
            'mayar.webhook_token' => $simpan['webhook_token'] !== '' ? $simpan['webhook_token'] : config('mayar.webhook_token'),
        ]);
    }

    /**
     * Simpan pengaturan. API key/token yang dikirim kosong tidak mengubah
     * nilai lama (supaya tidak perlu mengetik ulang kunci tiap menyimpan).
     *
     * @param  array<string, string|null>  $data
     */
    public function simpan(array $data): void
    {
        foreach (self::KUNCI as $nama => $kunci) {
            if (! array_key_exists($nama, $data)) {
                continue;
            }

            $nilai = trim((string) $data[$nama]);

            if (in_array($nama, self::RAHASIA, true)) {
                if ($nilai === '') {
                    continue;
                }

                $nilai = Crypt::encryptString($nilai);
            }

            PengaturanSitus::query()->updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        Cache::forget(self::CACHE);
    }

    /**
     * Nilai yang sedang berlaku per mode, dari halaman atau (kalau belum
     * diatur) dari .env. Dipakai untuk mengisi form dan untuk uji koneksi.
     *
     * @return array{api_key: string, base_url: string, sumber: string}
     */
    public function kredensial(string $mode): array
    {
        $simpan = $this->tersimpan();
        $dariEnv = config('mayar.dari_env.env') === $mode;
        $envBaseUrl = (string) config('mayar.dari_env.base_url');

        $apiKey = $simpan["{$mode}_api_key"] !== '' ? $simpan["{$mode}_api_key"] : ($dariEnv ? (string) config('mayar.dari_env.api_key') : '');
        $baseUrl = $simpan["{$mode}_base_url"] !== ''
            ? $simpan["{$mode}_base_url"]
            : ($dariEnv && $envBaseUrl !== '' ? $envBaseUrl : self::BASE_URL_BAWAAN[$mode]);

        return [
            'api_key' => $apiKey,
            'base_url' => rtrim($baseUrl, '/'),
            'sumber' => $simpan["{$mode}_api_key"] !== '' ? 'halaman' : ($apiKey !== '' ? 'env' : 'kosong'),
        ];
    }

    /**
     * Uji kredensial satu mode lewat GET /hl/v1/balance (hanya membaca saldo,
     * tidak membuat transaksi).
     *
     * @return array{berhasil: bool, pesan: string}
     */
    public function uji(string $mode): array
    {
        ['api_key' => $kunci, 'base_url' => $baseUrl] = $this->kredensial($mode);

        if ($kunci === '') {
            return ['berhasil' => false, 'pesan' => 'API key '.$this->label($mode).' belum diisi.'];
        }

        if ($mode === self::MODE_SANDBOX && parse_url($baseUrl, PHP_URL_HOST) === self::HOST_PRODUKSI) {
            return ['berhasil' => false, 'pesan' => 'Alamat API sandbox mengarah ke server produksi. Dibatalkan.'];
        }

        try {
            $respons = Http::baseUrl($baseUrl)->withToken($kunci)->acceptJson()->timeout(12)->get('/hl/v1/balance');
        } catch (ConnectionException) {
            return ['berhasil' => false, 'pesan' => "Server Mayar {$this->label($mode)} ({$baseUrl}) tidak bisa dihubungi. Coba lagi nanti."];
        }

        if ($respons->status() === 401 || $respons->status() === 403) {
            return ['berhasil' => false, 'pesan' => "API key {$this->label($mode)} ditolak Mayar (HTTP {$respons->status()}). Pastikan kunci diambil dari dashboard {$this->label($mode)}."];
        }

        if ($respons->failed()) {
            return ['berhasil' => false, 'pesan' => "Mayar {$this->label($mode)} membalas HTTP {$respons->status()}."];
        }

        $saldo = $respons->json('data.balance');

        return [
            'berhasil' => true,
            'pesan' => "Terhubung ke Mayar {$this->label($mode)}.".(is_numeric($saldo) ? ' Saldo: Rp'.number_format((int) $saldo, 0, ',', '.').'.' : ''),
        ];
    }

    public function label(string $mode): string
    {
        return $mode === self::MODE_PRODUKSI ? 'Produksi' : 'Sandbox';
    }
}
