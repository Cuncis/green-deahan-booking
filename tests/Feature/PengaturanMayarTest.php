<?php

namespace Tests\Feature;

use App\Models\PengaturanSitus;
use App\Models\User;
use App\Services\PengaturanMayar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Menu superadmin "Pembayaran Mayar": kredensial sandbox/produksi, uji koneksi, pindah mode.
 */
class PengaturanMayarTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/superadmin/pengaturan/mayar';

    protected function setUp(): void
    {
        parent::setUp();

        // Kondisi awal seperti .env lokal: sandbox dengan satu API key.
        config([
            'mayar.env' => 'sandbox',
            'mayar.api_key' => 'kunci-sandbox-env-1234',
            'mayar.base_url' => 'https://api.mayar.io',
            'mayar.webhook_token' => null,
            'mayar.dari_env' => ['env' => 'sandbox', 'api_key' => 'kunci-sandbox-env-1234', 'base_url' => null],
        ]);
    }

    private function superadmin(): User
    {
        $user = User::factory()->create();
        $user->is_superadmin = true;
        $user->save();

        return $user;
    }

    /**
     * @param  array<string, string>  $tambahan
     * @return array<string, string>
     */
    private function data(array $tambahan = []): array
    {
        return array_merge([
            'sandbox_api_key' => '',
            'production_api_key' => '',
            'sandbox_base_url' => 'https://api.mayar.io',
            'production_base_url' => 'https://api.mayar.id',
            'webhook_token' => '',
        ], $tambahan);
    }

    private function terapkanUlang(): void
    {
        app(PengaturanMayar::class)->terapkan();
    }

    public function test_hanya_superadmin_yang_bisa_membuka_dan_menyimpan(): void
    {
        $this->get(self::URL)->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get(self::URL)->assertForbidden();
        $this->actingAs(User::factory()->create())->put(self::URL, $this->data(['production_api_key' => 'x']))->assertForbidden();
    }

    public function test_halaman_menampilkan_kondisi_dari_env_tanpa_membocorkan_kunci(): void
    {
        $this->actingAs($this->superadmin())->get(self::URL)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('superadmin/PengaturanMayar')
            ->where('mode', 'sandbox')
            ->where('sumber', 'env')
            ->where('lingkungan.sandbox.kunciTerisi', true)
            ->where('lingkungan.sandbox.kunciAkhir', '1234')
            ->where('lingkungan.sandbox.sumberKunci', 'env')
            ->where('lingkungan.production.kunciTerisi', false)
            ->missing('lingkungan.sandbox.apiKey'))
            ->assertDontSee('kunci-sandbox-env-1234');
    }

    public function test_simpan_mengenkripsi_kunci_dan_mempertahankan_mode_dari_env(): void
    {
        $this->actingAs($this->superadmin())->put(self::URL, $this->data([
            'production_api_key' => 'kunci-produksi-5678',
            'webhook_token' => 'token-webhook-rahasia-panjang',
        ]))->assertSessionHas('success');

        $tersimpan = PengaturanSitus::query()->pluck('nilai', 'kunci');
        $this->assertSame('sandbox', $tersimpan['mayar_mode']);
        $this->assertStringNotContainsString('kunci-produksi-5678', $tersimpan['mayar_production_api_key']);
        $this->assertStringNotContainsString('token-webhook', $tersimpan['mayar_webhook_token']);

        $pengaturan = app(PengaturanMayar::class)->tersimpan();
        $this->assertSame('kunci-produksi-5678', $pengaturan['production_api_key']);
        // Kunci sandbox dari .env ikut disalin supaya halaman bisa mengambil alih.
        $this->assertSame('kunci-sandbox-env-1234', $pengaturan['sandbox_api_key']);

        $this->terapkanUlang();
        $this->assertSame('sandbox', config('mayar.env'));
        $this->assertSame('kunci-sandbox-env-1234', config('mayar.api_key'));
        $this->assertSame('token-webhook-rahasia-panjang', config('mayar.webhook_token'));
    }

    public function test_kunci_kosong_tidak_menghapus_kunci_lama(): void
    {
        $admin = $this->superadmin();
        $this->actingAs($admin)->put(self::URL, $this->data(['sandbox_api_key' => 'kunci-sandbox-baru']));
        $this->actingAs($admin)->put(self::URL, $this->data());

        $this->assertSame('kunci-sandbox-baru', app(PengaturanMayar::class)->tersimpan()['sandbox_api_key']);
    }

    public function test_alamat_sandbox_ke_server_produksi_dan_token_pendek_ditolak(): void
    {
        $this->actingAs($this->superadmin())->put(self::URL, $this->data([
            'sandbox_base_url' => 'https://api.mayar.id',
            'webhook_token' => 'pendek',
        ]))->assertSessionHasErrors(['sandbox_base_url', 'webhook_token']);

        $this->assertSame(0, PengaturanSitus::query()->count());
    }

    public function test_pindah_ke_produksi_ditolak_kalau_uji_koneksi_gagal(): void
    {
        Http::fake(['api.mayar.id/hl/v1/balance' => Http::response(['message' => 'Unauthorized'], 401)]);
        $admin = $this->superadmin();
        $this->actingAs($admin)->put(self::URL, $this->data(['production_api_key' => 'kunci-produksi-salah']));

        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'production'])->assertSessionHas('error');

        $this->terapkanUlang();
        $this->assertSame('sandbox', config('mayar.env'));
    }

    public function test_pindah_ke_produksi_dan_kembali_ke_sandbox(): void
    {
        Http::fake(['api.mayar.id/hl/v1/balance' => Http::response(['statusCode' => 200, 'data' => ['balance' => 150000]])]);
        $admin = $this->superadmin();
        $this->actingAs($admin)->put(self::URL, $this->data(['production_api_key' => 'kunci-produksi-5678']));

        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'production'])->assertSessionHas('success');

        $this->terapkanUlang();
        $this->assertSame('production', config('mayar.env'));
        $this->assertSame('kunci-produksi-5678', config('mayar.api_key'));
        $this->assertSame('https://api.mayar.id', config('mayar.base_url'));
        Http::assertSent(fn (HttpRequest $request) => $request->hasHeader('Authorization', 'Bearer kunci-produksi-5678'));

        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'sandbox'])->assertSessionHas('success');

        $this->terapkanUlang();
        $this->assertSame('sandbox', config('mayar.env'));
        $this->assertSame('kunci-sandbox-env-1234', config('mayar.api_key'));
        $this->assertSame('https://api.mayar.io', config('mayar.base_url'));
    }

    public function test_uji_koneksi_sandbox_melaporkan_saldo_atau_server_mati(): void
    {
        $admin = $this->superadmin();

        Http::fake(['api.mayar.io/hl/v1/balance' => Http::response(['statusCode' => 200, 'data' => ['balance' => 25000]])]);
        $this->actingAs($admin)->post(self::URL.'/uji', ['mode' => 'sandbox'])
            ->assertSessionHas('success', 'Terhubung ke Mayar Sandbox. Saldo: Rp25.000.');

        Http::fake(['api.mayar.io/*' => fn () => throw new ConnectionException('timeout')]);
        $this->actingAs($admin)->post(self::URL.'/uji', ['mode' => 'sandbox'])
            ->assertSessionHas('error', fn (string $pesan) => str_contains($pesan, 'tidak bisa dihubungi'));
    }

    public function test_menu_pembayaran_mayar_muncul_di_navigasi_superadmin(): void
    {
        $this->actingAs($this->superadmin())->get(self::URL)->assertInertia(fn (Assert $page) => $page
            ->where('navigasi', fn ($grup) => collect($grup)->pluck('item')->flatten(1)->contains(fn ($item) => $item['label'] === 'Pembayaran Mayar')));
    }
}
