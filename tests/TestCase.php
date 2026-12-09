<?php

namespace Tests;

use App\Models\Tenant;
use App\Services\DokuService;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;

abstract class TestCase extends BaseTestCase
{
    /**
     * Pola URL Http::fake() untuk membuat pembayaran DOKU Checkout (sandbox).
     */
    protected const URL_CHECKOUT_DOKU = 'api-sandbox.doku.com/checkout/v1/payment';

    /**
     * Every route belongs to the "web" group and passes through
     * IdentifikasiTenant, so tests need a tenant matching the request
     * host ("localhost", from APP_URL) once the database is ready.
     */
    protected function setUp(): void
    {
        parent::setUp();

        if (in_array(RefreshDatabase::class, class_uses_recursive(static::class), true)) {
            Tenant::factory()->create([
                'domain' => 'localhost',
                'status_aktif' => true,
            ]);
        }
    }

    /**
     * Body notifikasi DOKU Checkout seperti yang dikirim server DOKU.
     *
     * @param  'SUCCESS'|'EXPIRED'|'FAILED'|'PENDING'  $status
     * @return array<string, mixed>
     */
    protected function notifikasiDoku(string $invoice, int $jumlah, string $status = 'SUCCESS', string $channel = 'QRIS'): array
    {
        return [
            'service' => ['id' => $channel === 'QRIS' ? 'QRIS' : 'VIRTUAL_ACCOUNT'],
            'acquirer' => ['id' => 'BCA'],
            'channel' => ['id' => $channel],
            'order' => ['invoice_number' => $invoice, 'amount' => $jumlah],
            'transaction' => [
                'status' => $status,
                'date' => '2026-12-09T03:00:00Z',
                'original_request_id' => 'REQ-'.$invoice.'-'.$status,
            ],
        ];
    }

    /**
     * Kirim notifikasi DOKU bertanda tangan sah ke URL notifikasi, memakai
     * Client ID dan Secret Key dari phpunit.xml. Body dikirim sebagai byte
     * yang sama dengan yang ditandatangani.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function kirimNotifikasiDoku(array $payload, ?string $rahasia = null, string $url = '/api/webhook/pembayaran'): TestResponse
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $clientId = (string) config('doku.client_id');
        $requestId = (string) Str::uuid();
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');

        return $this->call('POST', $url, [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_CLIENT_ID' => $clientId,
            'HTTP_REQUEST_ID' => $requestId,
            'HTTP_REQUEST_TIMESTAMP' => $timestamp,
            'HTTP_SIGNATURE' => DokuService::tandaTangan($clientId, $requestId, $timestamp, $path, $json, $rahasia ?? (string) config('doku.secret_key')),
        ], $json);
    }

    /**
     * Jawaban palsu DOKU Checkout yang berhasil membuat halaman pembayaran.
     *
     * @return PromiseInterface
     */
    protected function responsCheckoutDoku(string $url = 'https://sandbox.doku.com/checkout-link-v2/token-uji', string $tokenId = 'token-uji')
    {
        return Http::response([
            'message' => ['SUCCESS'],
            'response' => ['payment' => ['token_id' => $tokenId, 'url' => $url]],
        ]);
    }
}
