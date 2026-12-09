<?php

namespace App\Services;

use App\Exceptions\DokuException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Pembungkus DOKU Checkout (non-SNAP): satu halaman pembayaran hosted untuk
 * booking, langganan tenant, perpanjangan tenant, dan pesanan toko.
 *
 * Setiap permintaan ke DOKU dan setiap notifikasi dari DOKU ditandatangani
 * HMAC-SHA256 memakai Secret Key, lihat
 * https://developers.doku.com/get-started-with-doku-api/signature-component/non-snap/signature-component-from-request-header
 *
 * Pengaman sandbox: selama DOKU_ENV bukan "production", service menolak
 * memanggil server produksi (api.doku.com), jadi tidak ada uang asli yang
 * bisa diproses dari lingkungan uji coba.
 */
class DokuService
{
    public const HOST_PRODUKSI = 'api.doku.com';

    public const PATH_CHECKOUT = '/checkout/v1/payment';

    /**
     * Buat halaman pembayaran DOKU Checkout. $invoice dipakai DOKU sebagai
     * order.invoice_number dan dikirim balik di notifikasi, jadi harus kode
     * unik milik kita (kode booking, kode pendaftaran, kode tagihan, atau
     * kode pesanan toko).
     *
     * @param  array{nama: string, email: ?string, telepon: ?string}  $pelanggan
     * @return array{token_id: string, url: string}
     */
    public function buatPembayaran(string $invoice, int $jumlah, string $deskripsi, string $callbackUrl, int $menitBerlaku, array $pelanggan): array
    {
        $body = [
            'order' => [
                'invoice_number' => $invoice,
                'amount' => $jumlah,
                'currency' => 'IDR',
                'callback_url' => $callbackUrl,
                'callback_url_result' => $callbackUrl,
                'auto_redirect' => true,
                'line_items' => [[
                    'name' => Str::limit($deskripsi, 250, ''),
                    'price' => $jumlah,
                    'quantity' => 1,
                ]],
            ],
            'payment' => [
                'payment_due_date' => max(1, $menitBerlaku),
            ],
            'customer' => array_filter([
                'name' => $this->namaPelanggan($pelanggan['nama']),
                'email' => $pelanggan['email'] ?: null,
                'phone' => $this->teleponPelanggan($pelanggan['telepon'] ?? null),
            ]),
        ];

        $respons = $this->kirim('POST', self::PATH_CHECKOUT, $body);
        $tokenId = $respons->json('response.payment.token_id');
        $url = $respons->json('response.payment.url');

        if (! is_string($url) || $url === '') {
            throw new DokuException('Respons DOKU tidak berisi link pembayaran.');
        }

        return ['token_id' => is_string($tokenId) ? $tokenId : '', 'url' => $url];
    }

    /**
     * Status pembayaran langsung dari DOKU (bukan dari isi notifikasi).
     * DOKU menyarankan memanggilnya minimal 60 detik setelah pembayaran.
     *
     * @return array{status: string, jumlah: int}
     */
    public function cekStatus(string $invoice): array
    {
        $respons = $this->kirim('GET', '/orders/v1/status/'.rawurlencode($invoice));
        $status = $respons->json('transaction.status');

        if (! is_string($status) || $status === '') {
            throw new DokuException('Respons status DOKU tidak berisi transaction.status.');
        }

        return ['status' => strtoupper($status), 'jumlah' => (int) round((float) $respons->json('order.amount', 0))];
    }

    /**
     * Cek tanda tangan notifikasi DOKU. Request-Target adalah path URL
     * notifikasi kita sendiri, Digest dari body mentah yang diterima.
     */
    public function notifikasiSah(Request $request): bool
    {
        $clientId = (string) config('doku.client_id');
        $rahasia = (string) config('doku.secret_key');
        $tandaTangan = (string) $request->header('Signature');

        if ($clientId === '' || $rahasia === '' || $tandaTangan === '') {
            return false;
        }

        if (! hash_equals($clientId, (string) $request->header('Client-Id'))) {
            return false;
        }

        $harapan = self::tandaTangan(
            $clientId,
            (string) $request->header('Request-Id'),
            (string) $request->header('Request-Timestamp'),
            '/'.ltrim($request->path(), '/'),
            $request->getContent(),
            $rahasia,
        );

        return hash_equals($harapan, $tandaTangan);
    }

    /**
     * Header Signature DOKU non-SNAP. Komponen dipisah baris baru tanpa
     * baris baru di akhir; Digest hanya ada kalau request punya body.
     */
    public static function tandaTangan(string $clientId, string $requestId, string $timestamp, string $target, ?string $body, string $rahasia): string
    {
        $komponen = [
            "Client-Id:{$clientId}",
            "Request-Id:{$requestId}",
            "Request-Timestamp:{$timestamp}",
            "Request-Target:{$target}",
        ];

        if ($body !== null && $body !== '') {
            $komponen[] = 'Digest:'.base64_encode(hash('sha256', $body, true));
        }

        return 'HMACSHA256='.base64_encode(hash_hmac('sha256', implode("\n", $komponen), $rahasia, true));
    }

    /**
     * Alamat API mengarah ke server produksi DOKU (huruf besar dan titik di
     * ujung nama host diabaikan).
     */
    public static function hostProduksi(string $baseUrl): bool
    {
        return strtolower(rtrim((string) parse_url($baseUrl, PHP_URL_HOST), '.')) === self::HOST_PRODUKSI;
    }

    public function modeSandbox(): bool
    {
        return config('doku.env') !== 'production';
    }

    /**
     * Kirim permintaan bertanda tangan. Body di-encode sekali dan byte yang
     * sama dipakai untuk Digest dan dikirim, supaya tanda tangannya cocok.
     *
     * @param  array<string, mixed>|null  $body
     */
    private function kirim(string $metode, string $path, ?array $body = null): Response
    {
        $clientId = (string) config('doku.client_id');
        $rahasia = (string) config('doku.secret_key');
        $baseUrl = (string) config('doku.base_url');

        if ($clientId === '' || $rahasia === '') {
            throw new DokuException('Client ID atau Secret Key DOKU belum diisi.');
        }

        if ($this->modeSandbox() && self::hostProduksi($baseUrl)) {
            throw new DokuException('DOKU masih mode sandbox tapi alamat API mengarah ke server produksi. Dibatalkan supaya tidak ada uang asli yang diproses.');
        }

        $json = $body === null ? null : json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $requestId = (string) Str::uuid();
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');

        $http = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout((int) config('doku.timeout', 15))
            ->withHeaders([
                'Client-Id' => $clientId,
                'Request-Id' => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature' => self::tandaTangan($clientId, $requestId, $timestamp, $path, $json, $rahasia),
            ]);

        try {
            $respons = $json === null
                ? $http->get($path)
                : $http->withBody($json, 'application/json')->send($metode, $path);
        } catch (ConnectionException) {
            throw new DokuException('Tidak bisa terhubung ke DOKU, coba lagi sebentar lagi.');
        }

        if ($respons->failed()) {
            $pesan = $respons->json('error_messages') ?? $respons->json('message') ?? $respons->json('error.message') ?? 'tanpa pesan';
            throw new DokuException("DOKU menolak permintaan (HTTP {$respons->status()}): ".(is_string($pesan) ? $pesan : json_encode($pesan)));
        }

        return $respons;
    }

    /**
     * DOKU meminta nama alfabet; angka dan simbol dibuang.
     */
    private function namaPelanggan(string $nama): string
    {
        $bersih = trim((string) preg_replace('/\s+/', ' ', (string) preg_replace('/[^\pL\s]/u', ' ', $nama)));

        return Str::limit($bersih !== '' ? $bersih : 'Pelanggan', 250, '');
    }

    /**
     * Format DOKU: kode negara + nomor, maksimal 16 digit (6281122334455).
     */
    private function teleponPelanggan(?string $telepon): ?string
    {
        $angka = preg_replace('/\D/', '', (string) $telepon);

        if ($angka === '' || $angka === null) {
            return null;
        }

        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        }

        return strlen($angka) <= 16 ? $angka : null;
    }
}
