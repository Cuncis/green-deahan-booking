<?php

namespace Tests\Feature;

use App\Models\PengaturanSitus;
use App\Models\User;
use App\Services\PengaturanDoku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Menu superadmin "Pembayaran DOKU": kredensial sandbox/produksi, uji koneksi, pindah mode.
 */
class PengaturanDokuTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/superadmin/pengaturan/doku';

    protected function setUp(): void
    {
        parent::setUp();

        // Kondisi awal seperti .env lokal: sandbox dengan satu pasang kredensial.
        config([
            'doku.env' => 'sandbox',
            'doku.client_id' => 'CLIENT-SANDBOX-ENV',
            'doku.secret_key' => 'rahasia-sandbox-env-1234',
            'doku.base_url' => 'https://api-sandbox.doku.com',
            'doku.dari_env' => ['env' => 'sandbox', 'client_id' => 'CLIENT-SANDBOX-ENV', 'secret_key' => 'rahasia-sandbox-env-1234', 'base_url' => null],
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
            'sandbox_client_id' => 'CLIENT-SANDBOX-ENV',
            'sandbox_secret_key' => '',
            'production_client_id' => '',
            'production_secret_key' => '',
        ], $tambahan);
    }

    private function terapkanUlang(): void
    {
        app(PengaturanDoku::class)->terapkan();
    }

    public function test_hanya_superadmin_yang_bisa_membuka_dan_menyimpan(): void
    {
        $this->get(self::URL)->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get(self::URL)->assertForbidden();
        $this->actingAs(User::factory()->create())->put(self::URL, $this->data(['production_secret_key' => 'x']))->assertForbidden();
    }

    public function test_halaman_menampilkan_kondisi_dari_env_tanpa_membocorkan_secret_key(): void
    {
        $this->actingAs($this->superadmin())->get(self::URL)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('superadmin/PengaturanDoku')
            ->where('mode', 'sandbox')
            ->where('sumber', 'env')
            ->where('lingkungan.sandbox.clientId', 'CLIENT-SANDBOX-ENV')
            ->where('lingkungan.sandbox.kunciTerisi', true)
            ->where('lingkungan.sandbox.kunciAkhir', '1234')
            ->where('lingkungan.sandbox.sumberKunci', 'env')
            ->where('lingkungan.production.kunciTerisi', false)
            ->where('notifikasiUrl', route('webhook.pembayaran'))
            ->missing('lingkungan.sandbox.secretKey'))
            ->assertDontSee('rahasia-sandbox-env-1234');
    }

    public function test_simpan_mengenkripsi_secret_key_dan_mempertahankan_mode_dari_env(): void
    {
        $this->actingAs($this->superadmin())->put(self::URL, $this->data([
            'production_client_id' => 'CLIENT-PRODUKSI',
            'production_secret_key' => 'rahasia-produksi-5678',
        ]))->assertSessionHas('success');

        $tersimpan = PengaturanSitus::query()->pluck('nilai', 'kunci');
        $this->assertSame('sandbox', $tersimpan['doku_mode']);
        $this->assertSame('CLIENT-PRODUKSI', $tersimpan['doku_production_client_id']);
        $this->assertStringNotContainsString('rahasia-produksi-5678', $tersimpan['doku_production_secret_key']);

        $pengaturan = app(PengaturanDoku::class)->tersimpan();
        $this->assertSame('rahasia-produksi-5678', $pengaturan['production_secret_key']);
        // Secret Key sandbox dari .env ikut disalin supaya halaman bisa mengambil alih.
        $this->assertSame('rahasia-sandbox-env-1234', $pengaturan['sandbox_secret_key']);

        $this->terapkanUlang();
        $this->assertSame('sandbox', config('doku.env'));
        $this->assertSame('CLIENT-SANDBOX-ENV', config('doku.client_id'));
        $this->assertSame('rahasia-sandbox-env-1234', config('doku.secret_key'));
        $this->assertSame('https://api-sandbox.doku.com', config('doku.base_url'));
    }

    public function test_secret_key_kosong_tidak_menghapus_kunci_lama(): void
    {
        $admin = $this->superadmin();
        $this->actingAs($admin)->put(self::URL, $this->data(['sandbox_secret_key' => 'rahasia-sandbox-baru']));
        $this->actingAs($admin)->put(self::URL, $this->data());

        $this->assertSame('rahasia-sandbox-baru', app(PengaturanDoku::class)->tersimpan()['sandbox_secret_key']);
    }

    public function test_pindah_ke_produksi_ditolak_kalau_uji_koneksi_gagal(): void
    {
        Http::fake(['api.doku.com/orders/v1/status/*' => Http::response(['error' => ['message' => 'Invalid signature']], 401)]);
        $admin = $this->superadmin();
        $this->actingAs($admin)->put(self::URL, $this->data(['production_client_id' => 'CLIENT-PRODUKSI', 'production_secret_key' => 'rahasia-salah']));

        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'production'])->assertSessionHas('error');

        $this->terapkanUlang();
        $this->assertSame('sandbox', config('doku.env'));
    }

    public function test_pindah_ke_produksi_dan_kembali_ke_sandbox(): void
    {
        Http::fake(['api.doku.com/orders/v1/status/*' => Http::response(['error' => ['code' => 'data_not_found']], 404)]);
        $admin = $this->superadmin();
        $this->actingAs($admin)->put(self::URL, $this->data(['production_client_id' => 'CLIENT-PRODUKSI', 'production_secret_key' => 'rahasia-produksi-5678']));

        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'production'])->assertSessionHas('success');

        $this->terapkanUlang();
        $this->assertSame('production', config('doku.env'));
        $this->assertSame('CLIENT-PRODUKSI', config('doku.client_id'));
        $this->assertSame('rahasia-produksi-5678', config('doku.secret_key'));
        $this->assertSame('https://api.doku.com', config('doku.base_url'));
        Http::assertSent(fn (HttpRequest $request) => $request->hasHeader('Client-Id', 'CLIENT-PRODUKSI') && str_starts_with($request->header('Signature')[0], 'HMACSHA256='));

        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'sandbox'])->assertSessionHas('success');

        $this->terapkanUlang();
        $this->assertSame('sandbox', config('doku.env'));
        $this->assertSame('CLIENT-SANDBOX-ENV', config('doku.client_id'));
        $this->assertSame('https://api-sandbox.doku.com', config('doku.base_url'));
    }

    public function test_uji_koneksi_sandbox_melaporkan_berhasil_atau_server_mati(): void
    {
        $admin = $this->superadmin();

        Http::fake(['api-sandbox.doku.com/orders/v1/status/*' => Http::response(['error' => ['code' => 'data_not_found', 'message' => 'Invoice Number or Req ID not found']], 404)]);
        $this->actingAs($admin)->post(self::URL.'/uji', ['mode' => 'sandbox'])
            ->assertSessionHas('success', 'Terhubung ke DOKU Sandbox, kredensial diterima.');

        Http::fake(['api-sandbox.doku.com/*' => fn () => throw new ConnectionException('timeout')]);
        $this->actingAs($admin)->post(self::URL.'/uji', ['mode' => 'sandbox'])
            ->assertSessionHas('error', fn (string $pesan) => str_contains($pesan, 'tidak bisa dihubungi'));
    }

    public function test_uji_koneksi_tanpa_kredensial_tidak_memanggil_doku(): void
    {
        Http::fake();

        $this->actingAs($this->superadmin())->post(self::URL.'/uji', ['mode' => 'production'])
            ->assertSessionHas('error', fn (string $pesan) => str_contains($pesan, 'belum diisi'));

        Http::assertNothingSent();
    }

    public function test_menu_pembayaran_doku_muncul_di_navigasi_superadmin(): void
    {
        $this->actingAs($this->superadmin())->get(self::URL)->assertInertia(fn (Assert $page) => $page
            ->where('navigasi', fn ($grup) => collect($grup)->pluck('item')->flatten(1)->contains(fn ($item) => $item['label'] === 'Pembayaran DOKU')));
    }

    public function test_saat_produksi_aktif_kredensial_produksi_baru_yang_gagal_uji_tidak_disimpan(): void
    {
        $admin = $this->superadmin();
        // Uji pertama (pindah ke produksi) lolos, uji kedua (kunci salah ketik) ditolak.
        Http::fakeSequence('api.doku.com/orders/v1/status/*')
            ->push(['error' => ['code' => 'data_not_found']], 404)
            ->push(['error' => ['message' => 'Invalid signature']], 401);
        $this->actingAs($admin)->put(self::URL, $this->data(['production_client_id' => 'CLIENT-PRODUKSI', 'production_secret_key' => 'rahasia-produksi-benar']));
        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'production'])->assertSessionHas('success');
        $this->terapkanUlang();

        $this->actingAs($admin)->put(self::URL, $this->data(['production_client_id' => 'CLIENT-PRODUKSI', 'production_secret_key' => 'rahasia-salah-ketik']))
            ->assertSessionHas('error', fn (string $pesan) => str_contains($pesan, 'tidak disimpan'));

        $this->assertSame('rahasia-produksi-benar', app(PengaturanDoku::class)->tersimpan()['production_secret_key']);
        Http::assertSent(fn (HttpRequest $request) => $request->hasHeader('Client-Id', 'CLIENT-PRODUKSI'));
    }

    public function test_saat_produksi_aktif_menyimpan_tanpa_mengganti_kredensial_produksi_tidak_menguji_ulang(): void
    {
        $admin = $this->superadmin();
        Http::fake(['api.doku.com/orders/v1/status/*' => Http::response(['error' => ['code' => 'data_not_found', 'message' => 'Invoice Number or Req ID not found']], 404)]);
        $this->actingAs($admin)->put(self::URL, $this->data(['production_client_id' => 'CLIENT-PRODUKSI', 'production_secret_key' => 'rahasia-produksi-benar']));
        $this->actingAs($admin)->post(self::URL.'/mode', ['mode' => 'production']);
        $this->terapkanUlang();

        $this->actingAs($admin)->put(self::URL, $this->data(['production_client_id' => 'CLIENT-PRODUKSI', 'sandbox_secret_key' => 'rahasia-sandbox-baru']))->assertSessionHas('success');

        Http::assertSentCount(1);
        $this->assertSame('rahasia-sandbox-baru', app(PengaturanDoku::class)->tersimpan()['sandbox_secret_key']);
    }

    public function test_uji_koneksi_menolak_404_tanpa_kode_data_not_found_dan_signature_salah(): void
    {
        $admin = $this->superadmin();

        Http::fakeSequence('api-sandbox.doku.com/*')
            ->push('Not Found', 404)
            ->push(['error' => ['code' => 'invalid_signature', 'message' => 'Invalid Header Signature']], 400);

        $this->actingAs($admin)->post(self::URL.'/uji', ['mode' => 'sandbox'])->assertSessionHas('error');
        $this->actingAs($admin)->post(self::URL.'/uji', ['mode' => 'sandbox'])
            ->assertSessionHas('error', fn (string $pesan) => str_contains($pesan, 'Invalid Header Signature'));
    }
}
