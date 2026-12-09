<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Exceptions\DokuException;
use App\Jobs\ProsesPembayaranToko;
use App\Mail\PesananTokoDibayar;
use App\Mail\PesananTokoDiterima;
use App\Models\Order;
use App\Models\PaymentWebhookLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Notifikasi DOKU untuk pesanan toko. Isi notifikasi tidak dipercaya: status
 * dan nominal dicek ulang ke Check Status API DOKU (dipalsukan dengan
 * Http::fake()). Queue di tes berjalan sync, jadi delay job tidak menunggu.
 */
class WebhookTokoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['toko.email_admin' => 'admin@greendeahan.test']);
        Mail::fake();
    }

    private function pesanan(array $override = []): Order
    {
        return Order::factory()->create(array_merge(['total' => 110000], $override));
    }

    private function fakeStatusDoku(Order $order, string $status, int $amount): void
    {
        Http::fake([
            'api-sandbox.doku.com/orders/v1/status/'.$order->code => Http::response([
                'order' => ['invoice_number' => $order->code, 'amount' => $amount],
                'transaction' => ['status' => $status, 'date' => '2026-12-09T03:00:00Z'],
            ]),
        ]);
    }

    /**
     * Isi notifikasi sengaja "meyakinkan", yang menentukan tetap jawaban
     * Check Status API DOKU.
     */
    private function kirim(Order $order, string $status = 'SUCCESS', int $amount = 110000): TestResponse
    {
        return $this->kirimNotifikasiDoku($this->notifikasiDoku($order->code, $amount, $status));
    }

    public function test_notifikasi_valid_menandai_pesanan_dibayar_dan_mengirim_email_admin(): void
    {
        $order = $this->pesanan();
        $this->fakeStatusDoku($order, 'SUCCESS', 110000);

        $this->kirim($order)->assertOk();

        $order->refresh();
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
        Mail::assertQueued(PesananTokoDibayar::class, fn (PesananTokoDibayar $mail) => $mail->hasTo('admin@greendeahan.test') && $mail->order->is($order));
        Mail::assertQueued(PesananTokoDiterima::class, fn (PesananTokoDiterima $mail) => $mail->hasTo($order->email) && $mail->order->is($order));
        $this->assertDatabaseHas('order_messages', ['order_id' => $order->id, 'channel' => 'email', 'template' => 'diterima', 'user_id' => null]);
        $this->assertDatabaseHas('payment_webhook_logs', ['order_id' => $order->id, 'event' => 'SUCCESS', 'result' => 'diproses']);
        Http::assertSent(fn ($request) => $request->url() === 'https://api-sandbox.doku.com/orders/v1/status/'.$order->code
            && $request->hasHeader('Client-Id', 'TEST-CLIENT-ID')
            && str_starts_with($request->header('Signature')[0], 'HMACSHA256='));
    }

    public function test_notifikasi_ganda_hanya_diproses_sekali(): void
    {
        $order = $this->pesanan();
        $this->fakeStatusDoku($order, 'SUCCESS', 110000);

        $this->kirim($order)->assertOk();
        $dibayarPertama = $order->fresh()->paid_at;
        $this->travel(5)->minutes();
        $this->kirim($order)->assertOk();

        $this->assertEquals($dibayarPertama, $order->fresh()->paid_at);
        Mail::assertQueued(PesananTokoDibayar::class, 1);
        Mail::assertQueued(PesananTokoDiterima::class, 1);
        $this->assertSame(['diproses', 'duplikat'], PaymentWebhookLog::orderBy('id')->pluck('result')->all());
    }

    public function test_nominal_berbeda_di_doku_ditolak(): void
    {
        $order = $this->pesanan();
        $this->fakeStatusDoku($order, 'SUCCESS', 1000);

        $this->kirim($order)->assertOk();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        Mail::assertNothingQueued();
        $log = PaymentWebhookLog::sole();
        $this->assertSame('ditolak', $log->result);
        $this->assertStringContainsString('1000', $log->message);
    }

    public function test_notifikasi_sukses_ditolak_kalau_doku_bilang_gagal(): void
    {
        $order = $this->pesanan();
        $this->fakeStatusDoku($order, 'EXPIRED', 110000);

        $this->kirim($order)->assertOk();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertSame('ditolak', PaymentWebhookLog::sole()->result);
    }

    public function test_notifikasi_tanpa_tanda_tangan_sah_ditolak_dan_tidak_dicatat(): void
    {
        Http::fake();
        $order = $this->pesanan();

        $this->kirimNotifikasiDoku($this->notifikasiDoku($order->code, 110000), rahasia: 'salah')->assertUnauthorized();
        $this->postJson('/api/webhook/pembayaran', $this->notifikasiDoku($order->code, 110000))->assertUnauthorized();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertSame(0, PaymentWebhookLog::count());
        Http::assertNothingSent();
    }

    public function test_status_selain_success_diabaikan_dengan_200(): void
    {
        Http::fake();
        $order = $this->pesanan();

        $this->kirim($order, 'PENDING')->assertOk();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertSame('diabaikan', PaymentWebhookLog::sole()->result);
        Http::assertNothingSent();
    }

    public function test_pesanan_kedaluwarsa_yang_ternyata_dibayar_tetap_ditandai_dibayar(): void
    {
        $order = $this->pesanan(['status' => OrderStatus::Expired]);
        $this->fakeStatusDoku($order, 'SUCCESS', 110000);

        $this->kirim($order)->assertOk();

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
    }

    public function test_pesanan_yang_sudah_diproses_admin_tidak_mundur_ke_dibayar(): void
    {
        Http::fake();
        $order = $this->pesanan(['status' => OrderStatus::Shipped, 'paid_at' => now()->subDay()]);

        $this->kirim($order)->assertOk();

        $this->assertSame(OrderStatus::Shipped, $order->fresh()->status);
        $this->assertSame('duplikat', PaymentWebhookLog::sole()->result);
        Http::assertNothingSent();
    }

    public function test_pesanan_tanpa_link_pembayaran_doku_ditolak(): void
    {
        Http::fake();
        $order = $this->pesanan(['payment_link' => null, 'payment_token' => null]);

        $this->kirim($order)->assertOk();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertSame('ditolak', PaymentWebhookLog::sole()->result);
        Http::assertNothingSent();
    }

    public function test_email_pembayaran_diterima_berisi_rincian_dan_link_status(): void
    {
        $order = Order::factory()->create(['customer_name' => 'Budi Santoso', 'total' => 205000, 'status' => OrderStatus::Paid]);
        $order->items()->create(['product_name' => 'Bola Padel', 'variant_name' => 'Kuning', 'unit_price' => 95000, 'unit_cost' => 70000, 'qty' => 2]);

        $html = (new PesananTokoDiterima($order))->render();

        $this->assertStringContainsString('Halo Budi Santoso', $html);
        $this->assertStringContainsString($order->code, $html);
        $this->assertStringContainsString('Bola Padel', $html);
        $this->assertStringContainsString('Rp190.000', $html);
        $this->assertStringContainsString('Rp205.000', $html);
        $this->assertStringContainsString($order->urlStatus(), $html);
        $this->assertStringContainsString(route('toko.lacak'), $html);
    }

    public function test_doku_masih_pending_dicek_ulang_dan_pesanan_belum_dibayar(): void
    {
        $order = $this->pesanan();
        $this->fakeStatusDoku($order, 'PENDING', 110000);

        $this->kirim($order)->assertOk();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertSame('menunggu', PaymentWebhookLog::sole()->result);
    }

    public function test_job_yang_gagal_total_memperingatkan_superadmin(): void
    {
        Log::spy();
        $order = $this->pesanan();
        $log = PaymentWebhookLog::factory()->create(['order_id' => $order->id]);

        (new ProsesPembayaranToko($log->id, $order->id))->failed(new DokuException('Tidak bisa terhubung ke DOKU'));

        Log::shouldHaveReceived('error')->once()->withArgs(fn (string $pesan, array $konteks) => str_contains($pesan, 'cek manual') && $konteks['kode'] === $order->code);
    }
}
