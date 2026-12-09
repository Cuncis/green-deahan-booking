<?php

namespace App\Services;

use App\Models\PengaturanSitus;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Pengaturan DOKU dari halaman superadmin (menu Pembayaran DOKU): dua
 * salinan kredensial (sandbox dan produksi) plus mode yang aktif. Disimpan di
 * pengaturan_situs; Secret Key dienkripsi.
 *
 * terapkan() dipanggil saat aplikasi boot dan menimpa config('doku.*'), jadi
 * DokuService dan PaymentService ikut tanpa diubah. Selama halaman belum
 * pernah disimpan, nilai dari .env tetap dipakai.
 */
class PengaturanDoku
{
    public const MODE_SANDBOX = 'sandbox';

    public const MODE_PRODUKSI = 'production';

    public const BASE_URL_BAWAAN = [
        self::MODE_SANDBOX => 'https://api-sandbox.doku.com',
        self::MODE_PRODUKSI => 'https://api.doku.com',
    ];

    private const CACHE = 'pengaturan_doku';

    private const KUNCI = [
        'mode' => 'doku_mode',
        'sandbox_client_id' => 'doku_sandbox_client_id',
        'sandbox_secret_key' => 'doku_sandbox_secret_key',
        'production_client_id' => 'doku_production_client_id',
        'production_secret_key' => 'doku_production_secret_key',
    ];

    private const RAHASIA = ['sandbox_secret_key', 'production_secret_key'];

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
     * Timpa config('doku.*') dengan pengaturan dari halaman superadmin.
     * Tidak melakukan apa pun selama halaman belum pernah disimpan.
     */
    public function terapkan(): void
    {
        $mode = $this->tersimpan()['mode'];

        if (! in_array($mode, [self::MODE_SANDBOX, self::MODE_PRODUKSI], true)) {
            return;
        }

        $kredensial = $this->kredensial($mode);

        config([
            'doku.env' => $mode,
            'doku.client_id' => $kredensial['client_id'] !== '' ? $kredensial['client_id'] : null,
            'doku.secret_key' => $kredensial['secret_key'] !== '' ? $kredensial['secret_key'] : null,
            'doku.base_url' => $kredensial['base_url'],
        ]);
    }

    /**
     * Simpan pengaturan. Secret Key yang dikirim kosong tidak mengubah nilai
     * lama (supaya tidak perlu mengetik ulang tiap menyimpan).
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
     * @return array{client_id: string, secret_key: string, base_url: string, sumber: string}
     */
    public function kredensial(string $mode): array
    {
        $simpan = $this->tersimpan();
        $dariEnv = config('doku.dari_env.env') === $mode;
        $envBaseUrl = (string) config('doku.dari_env.base_url');

        $clientId = $simpan["{$mode}_client_id"] !== '' ? $simpan["{$mode}_client_id"] : ($dariEnv ? (string) config('doku.dari_env.client_id') : '');
        $secretKey = $simpan["{$mode}_secret_key"] !== '' ? $simpan["{$mode}_secret_key"] : ($dariEnv ? (string) config('doku.dari_env.secret_key') : '');

        return [
            'client_id' => $clientId,
            'secret_key' => $secretKey,
            'base_url' => rtrim($dariEnv && $envBaseUrl !== '' ? $envBaseUrl : self::BASE_URL_BAWAAN[$mode], '/'),
            'sumber' => $simpan["{$mode}_secret_key"] !== '' ? 'halaman' : ($secretKey !== '' ? 'env' : 'kosong'),
        ];
    }

    /**
     * Uji kredensial satu mode lewat Check Status API untuk invoice acak yang
     * pasti tidak ada (hanya membaca, tidak membuat transaksi). Kredensial
     * yang salah ditolak DOKU (HTTP 400 invalid_signature atau 401/403);
     * yang benar dibalas 404 data_not_found atau data status.
     *
     * $calon menguji Client ID / Secret Key yang belum disimpan (kosong =
     * pakai yang tersimpan).
     *
     * @param  array{client_id?: string|null, secret_key?: string|null}  $calon
     * @return array{berhasil: bool, pesan: string}
     */
    public function uji(string $mode, array $calon = []): array
    {
        ['client_id' => $clientId, 'secret_key' => $rahasia, 'base_url' => $baseUrl] = $this->kredensial($mode);
        $clientId = trim((string) ($calon['client_id'] ?? '')) !== '' ? trim((string) $calon['client_id']) : $clientId;
        $rahasia = trim((string) ($calon['secret_key'] ?? '')) !== '' ? trim((string) $calon['secret_key']) : $rahasia;
        $label = $this->label($mode);

        if ($clientId === '' || $rahasia === '') {
            return ['berhasil' => false, 'pesan' => "Client ID atau Secret Key {$label} belum diisi."];
        }

        if ($mode === self::MODE_SANDBOX && DokuService::hostProduksi($baseUrl)) {
            return ['berhasil' => false, 'pesan' => 'Alamat API sandbox mengarah ke server produksi. Dibatalkan.'];
        }

        $path = '/orders/v1/status/UJI'.strtoupper(Str::random(10));
        $requestId = (string) Str::uuid();
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');

        try {
            $respons = Http::baseUrl($baseUrl)->acceptJson()->timeout(12)->withHeaders([
                'Client-Id' => $clientId,
                'Request-Id' => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature' => DokuService::tandaTangan($clientId, $requestId, $timestamp, $path, null, $rahasia),
            ])->get($path);
        } catch (ConnectionException) {
            return ['berhasil' => false, 'pesan' => "Server DOKU {$label} ({$baseUrl}) tidak bisa dihubungi. Coba lagi nanti."];
        }

        if (in_array($respons->status(), [401, 403], true)) {
            return ['berhasil' => false, 'pesan' => "Client ID atau Secret Key {$label} ditolak DOKU (HTTP {$respons->status()}). Pastikan keduanya diambil dari Back Office {$label}."];
        }

        // Kredensial benar: DOKU menjawab "data_not_found" untuk invoice percobaan.
        // 404 tanpa kode itu bisa berarti alamat API salah, bukan kredensial benar.
        if ($respons->successful() || ($respons->status() === 404 && $respons->json('error.code') === 'data_not_found')) {
            return ['berhasil' => true, 'pesan' => "Terhubung ke DOKU {$label}, kredensial diterima."];
        }

        $pesan = $respons->json('error.message') ?? $respons->json('message') ?? $respons->json('error_messages');

        return ['berhasil' => false, 'pesan' => "DOKU {$label} membalas HTTP {$respons->status()}".(is_string($pesan) ? ": {$pesan}" : (is_array($pesan) ? ': '.implode(', ', array_filter($pesan, 'is_string')) : '.'))];
    }

    public function label(string $mode): string
    {
        return $mode === self::MODE_PRODUKSI ? 'Produksi' : 'Sandbox';
    }
}
