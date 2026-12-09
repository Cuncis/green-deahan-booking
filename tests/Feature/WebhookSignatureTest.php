<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Cabang;
use App\Models\JadwalSlot;
use App\Models\Lapangan;
use App\Models\Tenant;
use App\Services\DokuService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian verifikasi tanda tangan notifikasi DOKU itu sendiri (header
 * Signature, lihat DokuService::notifikasiSah()). Untuk logika bisnis setelah
 * notifikasi diterima (konfirmasi booking, slot jadi booked, dst), lihat
 * PembayaranControllerTest.
 */
class WebhookSignatureTest extends TestCase
{
    use RefreshDatabase;

    private function tenant(): Tenant
    {
        return Tenant::where('domain', 'localhost')->firstOrFail();
    }

    private function buatBookingMenunggu(Tenant $tenant): Booking
    {
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id]);
        $lapangan = Lapangan::factory()->create(['tenant_id' => $tenant->id, 'cabang_id' => $cabang->id]);
        $slot = JadwalSlot::factory()->create([
            'tenant_id' => $tenant->id,
            'lapangan_id' => $lapangan->id,
            'status' => 'hold',
            'hold_sampai' => now()->addMinutes(10),
        ]);

        return Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'slot_id' => $slot->id,
            'status_booking' => 'menunggu',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadDasar(Booking $booking): array
    {
        return $this->notifikasiDoku($booking->kode_booking, (int) $booking->total_bayar);
    }

    private function assertBelumDiproses(Booking $booking): void
    {
        $this->assertDatabaseMissing('pembayaran', ['booking_id' => $booking->id]);
        $this->assertSame('menunggu', $booking->fresh()->status_booking);
    }

    public function test_notifikasi_ditolak_tanpa_tanda_tangan(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $response = $this->postJson('/api/webhook/pembayaran', $this->payloadDasar($booking));

        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthorized']);
        $this->assertBelumDiproses($booking);
    }

    public function test_notifikasi_ditolak_kalau_ditandatangani_dengan_secret_key_lain(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->kirimNotifikasiDoku($this->payloadDasar($booking), rahasia: 'secret-key-palsu')->assertStatus(401);

        $this->assertBelumDiproses($booking);
    }

    public function test_notifikasi_ditolak_kalau_body_diubah_setelah_ditandatangani(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());
        $payload = $this->payloadDasar($booking);
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $clientId = (string) config('doku.client_id');
        $signature = DokuService::tandaTangan($clientId, 'REQ-1', '2026-12-09T03:00:00Z', '/api/webhook/pembayaran', $json, (string) config('doku.secret_key'));

        $payload['order']['amount'] = 1;

        $this->call('POST', '/api/webhook/pembayaran', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_CLIENT_ID' => $clientId,
            'HTTP_REQUEST_ID' => 'REQ-1',
            'HTTP_REQUEST_TIMESTAMP' => '2026-12-09T03:00:00Z',
            'HTTP_SIGNATURE' => $signature,
        ], json_encode($payload, JSON_THROW_ON_ERROR))->assertStatus(401);

        $this->assertBelumDiproses($booking);
    }

    public function test_notifikasi_ditolak_kalau_client_id_beda(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());
        $json = json_encode($this->payloadDasar($booking), JSON_THROW_ON_ERROR);
        $signature = DokuService::tandaTangan('CLIENT-LAIN', 'REQ-2', '2026-12-09T03:00:00Z', '/api/webhook/pembayaran', $json, (string) config('doku.secret_key'));

        $this->call('POST', '/api/webhook/pembayaran', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_CLIENT_ID' => 'CLIENT-LAIN',
            'HTTP_REQUEST_ID' => 'REQ-2',
            'HTTP_REQUEST_TIMESTAMP' => '2026-12-09T03:00:00Z',
            'HTTP_SIGNATURE' => $signature,
        ], $json)->assertStatus(401);

        $this->assertBelumDiproses($booking);
    }

    public function test_notifikasi_diterima_dengan_tanda_tangan_sah(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $response = $this->kirimNotifikasiDoku($this->payloadDasar($booking));

        $response->assertOk();
        $response->assertJson(['message' => 'Webhook diterima.']);
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $booking->id, 'status' => 'sukses']);
        $this->assertSame('dikonfirmasi', $booking->fresh()->status_booking);
    }

    public function test_notifikasi_sah_tanpa_invoice_ditolak_400(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());
        $payload = $this->payloadDasar($booking);
        unset($payload['order']['invoice_number']);

        $this->kirimNotifikasiDoku($payload)->assertStatus(400);

        $this->assertBelumDiproses($booking);
    }

    public function test_tanda_tangan_mengikuti_format_komponen_doku(): void
    {
        $komponen = "Client-Id:C1\nRequest-Id:R1\nRequest-Timestamp:2020-09-22T01:51:00Z\nRequest-Target:/checkout/v1/payment\nDigest:".base64_encode(hash('sha256', '{"a":1}', true));

        $this->assertSame(
            'HMACSHA256='.base64_encode(hash_hmac('sha256', $komponen, 'RAHASIA', true)),
            DokuService::tandaTangan('C1', 'R1', '2020-09-22T01:51:00Z', '/checkout/v1/payment', '{"a":1}', 'RAHASIA'),
        );
        $this->assertSame(
            'HMACSHA256='.base64_encode(hash_hmac('sha256', "Client-Id:C1\nRequest-Id:R1\nRequest-Timestamp:2020-09-22T01:51:00Z\nRequest-Target:/orders/v1/status/X", 'RAHASIA', true)),
            DokuService::tandaTangan('C1', 'R1', '2020-09-22T01:51:00Z', '/orders/v1/status/X', null, 'RAHASIA'),
        );
    }
}
