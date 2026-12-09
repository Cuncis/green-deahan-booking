<?php

namespace Tests\Feature;

use App\Jobs\KirimNotifikasiWhatsApp;
use App\Models\Booking;
use App\Models\Cabang;
use App\Models\JadwalSlot;
use App\Models\Lapangan;
use App\Models\ReminderLog;
use App\Models\Tenant;
use App\Models\TenantFitur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PembayaranControllerTest extends TestCase
{
    use RefreshDatabase;

    private function tenant(): Tenant
    {
        return Tenant::where('domain', 'localhost')->firstOrFail();
    }

    private function buatBookingMenunggu(Tenant $tenant, array $slotOverride = []): Booking
    {
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id]);
        $lapangan = Lapangan::factory()->create([
            'tenant_id' => $tenant->id,
            'cabang_id' => $cabang->id,
        ]);
        $slot = JadwalSlot::factory()->create(array_merge([
            'tenant_id' => $tenant->id,
            'lapangan_id' => $lapangan->id,
            'status' => 'hold',
            'hold_sampai' => now()->addMinutes(10),
        ], $slotOverride));

        return Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'slot_id' => $slot->id,
            'status_booking' => 'menunggu',
        ]);
    }

    /**
     * @param  'PAID'|'EXPIRED'|'UNPAID'  $status
     * @return array<string, mixed>
     */
    private function payloadWebhook(Booking $booking, string $status, string $channel = 'QRIS'): array
    {
        $statusDoku = ['PAID' => 'SUCCESS', 'EXPIRED' => 'EXPIRED', 'UNPAID' => 'PENDING'][$status];

        return $this->notifikasiDoku($booking->kode_booking, (int) $booking->total_bayar, $statusDoku, $channel);
    }

    /**
     * Notifikasi bertanda tangan sah, lihat TestCase::kirimNotifikasiDoku().
     * Verifikasi tanda tangannya sendiri diuji di WebhookSignatureTest.
     *
     * @param  array<string, mixed>  $payload
     */
    private function postWebhook(string $url, array $payload): TestResponse
    {
        return $this->kirimNotifikasiDoku($payload, url: $url);
    }

    public function test_webhook_bisa_diakses_tanpa_tenant_terdaftar_di_domain(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $response = $this->postWebhook(
            'http://domain-tidak-terdaftar.test/api/webhook/pembayaran',
            $this->payloadWebhook($booking, 'PAID'),
        );

        $response->assertOk();
    }

    public function test_webhook_selalu_membuat_record_pembayaran(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'UNPAID'));

        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'status' => 'pending',
        ]);
    }

    public function test_webhook_sukses_mengonfirmasi_booking_dan_slot_jadi_booked(): void
    {
        Queue::fake();

        $booking = $this->buatBookingMenunggu($this->tenant());

        $response = $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'));

        $response->assertOk();
        $this->assertSame('dikonfirmasi', $booking->fresh()->status_booking);
        $this->assertSame('booked', $booking->fresh()->slot->status);
        $this->assertNull($booking->fresh()->slot->hold_sampai);

        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'status' => 'sukses',
            'metode' => 'qris',
            'kode_transaksi_gateway' => 'REQ-'.$booking->kode_booking.'-SUCCESS',
        ]);
    }

    public function test_webhook_sukses_dispatch_job_notifikasi_whatsapp(): void
    {
        Queue::fake();

        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'));

        Queue::assertPushed(KirimNotifikasiWhatsApp::class, function ($job) use ($booking) {
            return $job->booking->is($booking);
        });
    }

    public function test_webhook_sukses_menjadwalkan_reminder_kalau_fitur_reminder_otomatis_aktif(): void
    {
        Queue::fake();

        $tenant = $this->tenant();

        TenantFitur::create(array_merge(
            ['tenant_id' => $tenant->id],
            TenantFitur::presetUntukPaket('premium'),
        ));

        $booking = $this->buatBookingMenunggu($tenant, [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '18:00',
        ]);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'));

        $this->assertDatabaseHas('reminder_log', [
            'booking_id' => $booking->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_webhook_sukses_tidak_menjadwalkan_reminder_kalau_fitur_tidak_aktif(): void
    {
        Queue::fake();

        $tenant = $this->tenant();

        TenantFitur::create(array_merge(
            ['tenant_id' => $tenant->id],
            TenantFitur::presetUntukPaket('basic'),
        ));

        $booking = $this->buatBookingMenunggu($tenant);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'));

        $this->assertDatabaseCount('reminder_log', 0);
    }

    public function test_webhook_gagal_melepas_slot_dan_membatalkan_booking(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $response = $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'EXPIRED'));

        $response->assertOk();
        $this->assertSame('dibatalkan', $booking->fresh()->status_booking);
        $this->assertSame('kosong', $booking->fresh()->slot->status);
        $this->assertNull($booking->fresh()->slot->hold_sampai);

        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'status' => 'gagal',
        ]);
    }

    public function test_webhook_kode_booking_tidak_ditemukan_mengembalikan_404(): void
    {
        $response = $this->postWebhook('/api/webhook/pembayaran', $this->notifikasiDoku('TIDAK-ADA', 10000));

        $response->assertNotFound();
    }

    public function test_webhook_metode_va_dipetakan_dengan_benar(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $payload = $this->payloadWebhook($booking, 'PAID', 'VIRTUAL_ACCOUNT_BCA');

        $response = $this->postWebhook('/api/webhook/pembayaran', $payload);

        $response->assertOk();
        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'status' => 'sukses',
            'metode' => 'va',
        ]);
    }

    public function test_webhook_metode_ewallet_dipetakan_dengan_benar(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $payload = $this->payloadWebhook($booking, 'PAID', 'EMONEY_SHOPEE_PAY');

        $response = $this->postWebhook('/api/webhook/pembayaran', $payload);

        $response->assertOk();
        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'status' => 'sukses',
            'metode' => 'ewallet',
        ]);
    }

    public function test_webhook_metode_lain_dicatat_sebagai_lainnya_dan_tetap_mengonfirmasi_booking(): void
    {
        Queue::fake();

        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID', 'CREDIT_CARD'))->assertOk();

        $this->assertSame('dikonfirmasi', $booking->fresh()->status_booking);
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $booking->id, 'status' => 'sukses', 'metode' => 'lainnya']);
    }

    public function test_webhook_failed_belum_final_dan_tidak_membatalkan_booking(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->notifikasiDoku($booking->kode_booking, (int) $booking->total_bayar, 'FAILED'))->assertOk();

        $this->assertSame('menunggu', $booking->fresh()->status_booking);
        $this->assertSame('hold', $booking->slot->fresh()->status);
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $booking->id, 'status' => 'pending']);
    }

    public function test_webhook_sukses_dengan_nominal_beda_tidak_mengonfirmasi_booking(): void
    {
        Queue::fake();
        Log::spy();

        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->notifikasiDoku($booking->kode_booking, (int) $booking->total_bayar - 1000))->assertOk();

        $this->assertSame('menunggu', $booking->fresh()->status_booking);
        Queue::assertNothingPushed();
        Log::shouldHaveReceived('error')->once()->withArgs(fn (string $pesan, array $konteks) => str_contains($pesan, 'Nominal') && $konteks['kode'] === $booking->kode_booking);
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $booking->id, 'status' => 'pending', 'waktu_bayar' => null]);
        $this->assertDatabaseMissing('pembayaran', ['booking_id' => $booking->id, 'status' => 'sukses']);
    }

    /**
     * Booking yang sudah dibatalkan command pelepas slot: slot kosong lagi
     * (atau sudah dipegang customer lain), invoice DOKU masih bisa dibayar.
     */
    private function buatBookingDibatalkan(Tenant $tenant, array $slotOverride = []): Booking
    {
        $booking = $this->buatBookingMenunggu($tenant, array_merge(['status' => 'kosong', 'hold_sampai' => null], $slotOverride));
        $booking->update(['status_booking' => 'dibatalkan', 'alasan_pembatalan' => Booking::ALASAN_WAKTU_HABIS]);

        return $booking;
    }

    private function bookingLain(Booking $booking, string $status): Booking
    {
        return Booking::factory()->create([
            'tenant_id' => $booking->tenant_id,
            'slot_id' => $booking->slot_id,
            'status_booking' => $status,
        ]);
    }

    public function test_pembayaran_telat_tidak_menimpa_slot_yang_sudah_dibooking_customer_lain(): void
    {
        Queue::fake();

        $telat = $this->buatBookingDibatalkan($this->tenant(), ['status' => 'booked']);
        $lain = $this->bookingLain($telat, 'dikonfirmasi');

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        $this->assertSame('dibatalkan', $telat->fresh()->status_booking);
        $this->assertSame('booked', $telat->slot->fresh()->status);
        $this->assertSame('dikonfirmasi', $lain->fresh()->status_booking);
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $telat->id, 'status' => 'sukses']);
        Queue::assertNothingPushed();
    }

    public function test_pembayaran_telat_tidak_menimpa_slot_yang_sedang_ditahan_customer_lain(): void
    {
        Queue::fake();

        $telat = $this->buatBookingDibatalkan($this->tenant(), ['status' => 'hold', 'hold_sampai' => now()->addMinutes(5), 'hold_token' => 'token-lain']);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        $this->assertSame('dibatalkan', $telat->fresh()->status_booking);
        $this->assertSame('hold', $telat->slot->fresh()->status);
        Queue::assertNothingPushed();
    }

    public function test_pembayaran_telat_tercatat_sebagai_error_untuk_refund_manual(): void
    {
        Log::spy();

        $telat = $this->buatBookingDibatalkan($this->tenant(), ['status' => 'booked']);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        Log::shouldHaveReceived('error')->once()->withArgs(fn (string $pesan, array $konteks) => str_contains($pesan, 'refund manual') && $konteks['kode_booking'] === $telat->kode_booking);
    }

    public function test_pembayaran_telat_menghidupkan_booking_kalau_slot_masih_kosong(): void
    {
        Queue::fake();

        $telat = $this->buatBookingDibatalkan($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        $this->assertSame('dikonfirmasi', $telat->fresh()->status_booking);
        $this->assertSame('booked', $telat->slot->fresh()->status);
        Queue::assertPushed(KirimNotifikasiWhatsApp::class);
    }

    public function test_pembayaran_telat_tidak_menghidupkan_booking_kalau_slot_sudah_lewat(): void
    {
        Queue::fake();

        $telat = $this->buatBookingDibatalkan($this->tenant(), ['tanggal' => now()->subDay()->toDateString()]);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        $this->assertSame('dibatalkan', $telat->fresh()->status_booking);
        $this->assertSame('kosong', $telat->slot->fresh()->status);
        Queue::assertNothingPushed();
    }

    public function test_pembayaran_telat_tidak_menghidupkan_booking_kalau_ada_booking_aktif_lain_di_slot_kosong(): void
    {
        Queue::fake();

        $telat = $this->buatBookingDibatalkan($this->tenant());
        $this->bookingLain($telat, 'menunggu');

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        $this->assertSame('dibatalkan', $telat->fresh()->status_booking);
        $this->assertSame('kosong', $telat->slot->fresh()->status);
        Queue::assertNothingPushed();
    }

    public function test_webhook_sukses_yang_dikirim_ulang_tidak_mengirim_notifikasi_atau_reminder_dua_kali(): void
    {
        Queue::fake();

        $tenant = $this->tenant();
        TenantFitur::create(array_merge(['tenant_id' => $tenant->id], TenantFitur::presetUntukPaket('premium')));
        $booking = $this->buatBookingMenunggu($tenant);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'))->assertOk();
        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'))->assertOk();

        Queue::assertPushed(KirimNotifikasiWhatsApp::class, 1);
        $this->assertSame(1, ReminderLog::where('booking_id', $booking->id)->count());
    }

    public function test_webhook_expired_tidak_melepas_slot_yang_sudah_dibooking_customer_lain(): void
    {
        $lama = $this->buatBookingDibatalkan($this->tenant(), ['status' => 'booked']);
        $lain = $this->bookingLain($lama, 'dikonfirmasi');

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($lama, 'EXPIRED'))->assertOk();

        $this->assertSame('booked', $lama->slot->fresh()->status);
        $this->assertSame('dikonfirmasi', $lain->fresh()->status_booking);
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $lama->id, 'status' => 'gagal']);
    }

    public function test_webhook_gagal_tidak_membatalkan_booking_yang_sudah_dikonfirmasi(): void
    {
        $booking = $this->buatBookingMenunggu($this->tenant(), ['status' => 'booked', 'hold_sampai' => null]);
        $booking->update(['status_booking' => 'dikonfirmasi']);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'EXPIRED'))->assertOk();

        $this->assertSame('dikonfirmasi', $booking->fresh()->status_booking);
        $this->assertSame('booked', $booking->slot->fresh()->status);
    }

    public function test_pembayaran_telat_tidak_menghidupkan_booking_yang_dibatalkan_admin(): void
    {
        Queue::fake();

        $dibatalkanAdmin = $this->buatBookingDibatalkan($this->tenant());
        $dibatalkanAdmin->update(['alasan_pembatalan' => null]);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($dibatalkanAdmin, 'PAID'))->assertOk();

        $this->assertSame('dibatalkan', $dibatalkanAdmin->fresh()->status_booking);
        $this->assertSame('kosong', $dibatalkanAdmin->slot->fresh()->status);
        Queue::assertNothingPushed();
    }

    public function test_webhook_paid_yang_dikirim_ulang_setelah_admin_membatalkan_tidak_menghidupkan_booking(): void
    {
        Queue::fake();

        $booking = $this->buatBookingMenunggu($this->tenant());

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'))->assertOk();
        $booking->fresh()->update(['status_booking' => 'dibatalkan', 'alasan_pembatalan' => 'Refund']);
        $booking->slot->update(['status' => 'kosong']);
        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'))->assertOk();

        $this->assertSame('dibatalkan', $booking->fresh()->status_booking);
        $this->assertSame('kosong', $booking->slot->fresh()->status);
        $this->assertSame(1, $booking->pembayaran()->count());
        Queue::assertPushed(KirimNotifikasiWhatsApp::class, 1);
    }

    public function test_pembayaran_telat_menghidupkan_booking_kalau_hold_slot_kadaluarsa_dan_belum_dilepas_cron(): void
    {
        Queue::fake();

        $telat = $this->buatBookingDibatalkan($this->tenant(), ['status' => 'hold', 'hold_sampai' => now()->subMinute(), 'hold_token' => 'token-lama']);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($telat, 'PAID'))->assertOk();

        $this->assertSame('dikonfirmasi', $telat->fresh()->status_booking);
        $this->assertSame('booked', $telat->slot->fresh()->status);
    }

    public function test_webhook_pada_booking_selesai_tidak_mengubah_apa_apa(): void
    {
        Queue::fake();

        $booking = $this->buatBookingMenunggu($this->tenant(), ['status' => 'booked', 'hold_sampai' => null]);
        $booking->update(['status_booking' => 'selesai']);

        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'PAID'))->assertOk();
        $this->postWebhook('/api/webhook/pembayaran', $this->payloadWebhook($booking, 'EXPIRED'))->assertOk();

        $this->assertSame('selesai', $booking->fresh()->status_booking);
        $this->assertSame('booked', $booking->slot->fresh()->status);
        Queue::assertNothingPushed();
    }
}
