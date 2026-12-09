<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Pengujian aktivasi otomatis tenant lewat notifikasi DOKU
 * (PembayaranController::prosesWebhookLangganan()), pengganti aktivasi
 * manual lewat `php artisan tenant:activate`. Verifikasi tanda tangan
 * notifikasi itu sendiri ada di WebhookSignatureTest.
 */
class TenantBillingWebhookTest extends TestCase
{
    use RefreshDatabase;

    private function buatTenantMenunggu(array $override = []): Tenant
    {
        return Tenant::factory()->create(array_merge([
            'paket' => 'pro',
            'status_aktif' => false,
            'tanggal_mulai' => null,
            'tanggal_berakhir' => null,
            'kode_pendaftaran' => Tenant::generateKodePendaftaran(),
            'email_admin' => 'owner@arenabaru.test',
        ], $override));
    }

    /**
     * channel.id sengaja kartu kredit: pembayaran langganan tenant tidak
     * bergantung pada metode pembayaran.
     *
     * @return array<string, mixed>
     */
    private function payloadLangganan(Tenant $tenant, string $status, ?int $jumlah = null): array
    {
        $statusDoku = ['PAID' => 'SUCCESS', 'UNPAID' => 'PENDING', 'EXPIRED' => 'EXPIRED'][$status];

        return $this->notifikasiDoku($tenant->kode_pendaftaran, $jumlah ?? Tenant::HARGA_PAKET[$tenant->paket], $statusDoku, 'CREDIT_CARD');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postWebhook(array $payload): TestResponse
    {
        return $this->kirimNotifikasiDoku($payload);
    }

    public function test_webhook_langganan_sukses_mengaktifkan_tenant_dan_membuat_invitation(): void
    {
        $tenant = $this->buatTenantMenunggu();

        $response = $this->postWebhook($this->payloadLangganan($tenant, 'PAID'));

        $response->assertOk();
        $response->assertJson(['message' => 'Webhook diterima.']);

        $tenant->refresh();
        $this->assertTrue($tenant->status_aktif);
        $this->assertNotNull($tenant->dibayar_at);
        $this->assertNotNull($tenant->tanggal_mulai);
        $this->assertNotNull($tenant->tanggal_berakhir);
        $this->assertEqualsWithDelta(today()->addDays(365)->timestamp, $tenant->tanggal_berakhir->timestamp, 5);

        $this->assertDatabaseHas('tenant_invitations', [
            'tenant_id' => $tenant->id,
            'email' => 'owner@arenabaru.test',
            'role' => 'owner',
        ]);
    }

    public function test_webhook_langganan_diulang_tidak_memperpanjang_tanggal_berakhir_dua_kali(): void
    {
        $tenant = $this->buatTenantMenunggu();
        $payload = $this->payloadLangganan($tenant, 'PAID');

        $this->postWebhook($payload)->assertOk();
        $tanggalBerakhirPertama = $tenant->fresh()->tanggal_berakhir;

        $this->postWebhook($payload)->assertOk();
        $tanggalBerakhirKedua = $tenant->fresh()->tanggal_berakhir;

        $this->assertTrue($tanggalBerakhirPertama->equalTo($tanggalBerakhirKedua));
        $this->assertDatabaseCount('tenant_invitations', 1);
    }

    public function test_webhook_langganan_belum_dibayar_tidak_mengaktifkan_tenant(): void
    {
        $tenant = $this->buatTenantMenunggu();

        $response = $this->postWebhook($this->payloadLangganan($tenant, 'UNPAID'));

        $response->assertOk();

        $tenant->refresh();
        $this->assertFalse($tenant->status_aktif);
        $this->assertNull($tenant->dibayar_at);
        $this->assertDatabaseCount('tenant_invitations', 0);
    }

    public function test_webhook_langganan_kode_pendaftaran_tidak_ditemukan_mengembalikan_404(): void
    {
        $response = $this->postWebhook($this->notifikasiDoku('TNT-TIDAK-ADA', 1_500_000));

        $response->assertNotFound();
    }

    public function test_webhook_langganan_tanpa_email_admin_tetap_aktif_tanpa_invitation(): void
    {
        $tenant = $this->buatTenantMenunggu(['email_admin' => null]);

        $response = $this->postWebhook($this->payloadLangganan($tenant, 'PAID'));

        $response->assertOk();

        $tenant->refresh();
        $this->assertTrue($tenant->status_aktif);
        $this->assertDatabaseCount('tenant_invitations', 0);
    }

    public function test_webhook_langganan_dengan_nominal_beda_tidak_mengaktifkan_tenant(): void
    {
        $tenant = $this->buatTenantMenunggu();

        $this->postWebhook($this->payloadLangganan($tenant, 'PAID', 10_000))->assertOk();

        $tenant->refresh();
        $this->assertFalse($tenant->status_aktif);
        $this->assertNull($tenant->dibayar_at);
        $this->assertDatabaseCount('tenant_invitations', 0);
    }
}
