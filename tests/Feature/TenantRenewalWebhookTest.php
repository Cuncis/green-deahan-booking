<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantTagihanPerpanjangan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Pengujian aktivasi ulang tenant lewat notifikasi DOKU untuk invoice
 * perpanjangan (PembayaranController::prosesWebhookPerpanjangan()).
 * Verifikasi tanda tangan notifikasi itu sendiri ada di WebhookSignatureTest, dan
 * pengujian jalur pendaftaran tenant baru (bukan perpanjangan) ada di
 * TenantBillingWebhookTest.
 */
class TenantRenewalWebhookTest extends TestCase
{
    use RefreshDatabase;

    private function buatTagihan(array $tenantOverride = []): TenantTagihanPerpanjangan
    {
        $tenant = Tenant::factory()->create(array_merge([
            'paket' => 'pro',
            'status_aktif' => true,
            'tanggal_berakhir' => today()->addDays(10),
        ], $tenantOverride));

        return TenantTagihanPerpanjangan::create([
            'tenant_id' => $tenant->id,
            'kode' => TenantTagihanPerpanjangan::generateKode(),
            'jumlah' => Tenant::hitungHargaPerpanjangan('pro'),
            'link_pembayaran' => 'https://sandbox.doku.com/checkout-link-v2/fake',
            'status' => 'menunggu',
            'dikirim_pada' => now(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadPerpanjangan(TenantTagihanPerpanjangan $tagihan, string $status, ?int $jumlah = null): array
    {
        $statusDoku = ['PAID' => 'SUCCESS', 'UNPAID' => 'PENDING', 'EXPIRED' => 'EXPIRED'][$status];

        return $this->notifikasiDoku($tagihan->kode, $jumlah ?? (int) $tagihan->jumlah, $statusDoku, 'VIRTUAL_ACCOUNT_BCA');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postWebhook(array $payload): TestResponse
    {
        return $this->kirimNotifikasiDoku($payload);
    }

    public function test_webhook_sukses_menandai_tagihan_dibayar_dan_memperpanjang_tanggal_berakhir(): void
    {
        $tagihan = $this->buatTagihan();
        $tanggalBerakhirSebelum = $tagihan->tenant->tanggal_berakhir->copy();

        $response = $this->postWebhook($this->payloadPerpanjangan($tagihan, 'PAID'));

        $response->assertOk();
        $response->assertJson(['message' => 'Webhook diterima.']);

        $tagihan->refresh();
        $this->assertSame('dibayar', $tagihan->status);
        $this->assertNotNull($tagihan->dibayar_pada);

        $tenant = $tagihan->tenant->fresh();
        $this->assertTrue($tenant->status_aktif);
        $this->assertTrue($tenant->tanggal_berakhir->greaterThan($tanggalBerakhirSebelum));
        $this->assertEqualsWithDelta($tanggalBerakhirSebelum->addDays(365)->timestamp, $tenant->tanggal_berakhir->timestamp, 5);
    }

    public function test_webhook_sukses_mengaktifkan_ulang_tenant_yang_sudah_dinonaktifkan(): void
    {
        $tagihan = $this->buatTagihan([
            'status_aktif' => false,
            'tanggal_berakhir' => today()->subDays(9),
        ]);

        $this->postWebhook($this->payloadPerpanjangan($tagihan, 'PAID'))->assertOk();

        $this->assertTrue($tagihan->tenant->fresh()->status_aktif);
    }

    public function test_webhook_diulang_tidak_memperpanjang_dua_kali(): void
    {
        $tagihan = $this->buatTagihan();
        $payload = $this->payloadPerpanjangan($tagihan, 'PAID');

        $this->postWebhook($payload)->assertOk();
        $tanggalBerakhirPertama = $tagihan->tenant->fresh()->tanggal_berakhir;

        $this->postWebhook($payload)->assertOk();
        $tanggalBerakhirKedua = $tagihan->tenant->fresh()->tanggal_berakhir;

        $this->assertTrue($tanggalBerakhirPertama->equalTo($tanggalBerakhirKedua));
    }

    public function test_webhook_belum_dibayar_tidak_memperpanjang(): void
    {
        $tagihan = $this->buatTagihan();

        $this->postWebhook($this->payloadPerpanjangan($tagihan, 'UNPAID'))->assertOk();

        $tagihan->refresh();
        $this->assertSame('menunggu', $tagihan->status);
        $this->assertTrue($tagihan->tenant->fresh()->status_aktif);
    }

    public function test_webhook_kode_tidak_ditemukan_mengembalikan_404(): void
    {
        $response = $this->postWebhook($this->notifikasiDoku('PRP-TIDAK-ADA', 1_750_000));

        $response->assertNotFound();
    }

    public function test_webhook_dengan_nominal_beda_tidak_memperpanjang(): void
    {
        $tagihan = $this->buatTagihan();

        $this->postWebhook($this->payloadPerpanjangan($tagihan, 'PAID', 1000))->assertOk();

        $this->assertSame('menunggu', $tagihan->fresh()->status);
    }
}
