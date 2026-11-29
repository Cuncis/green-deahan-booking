<?php

namespace Tests\Feature;

use App\Models\Staf;
use App\Models\Tenant;
use App\Models\User;
use App\Services\KeamananLoginService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\SuspiciousLogin\Checks\ImpossibleTravelCheck;
use Spatie\SuspiciousLogin\Checks\NewDeviceCheck;
use Spatie\SuspiciousLogin\Models\LoginAttempt;
use Spatie\SuspiciousLogin\Presets\MonitorOnlyPreset;
use Tests\TestCase;

/**
 * Halaman Keamanan Login (superadmin) dan pencatatan login lewat
 * spatie/laravel-suspicious-login: semua login dicatat dan dinilai,
 * tidak ada yang diblokir atau dikirimi email.
 */
class KeamananLoginTest extends TestCase
{
    use RefreshDatabase;

    private function superadmin(): User
    {
        $user = User::factory()->create(['name' => 'Admin Platform', 'email' => 'admin@platform.test']);
        $user->is_superadmin = true;
        $user->save();

        return $user;
    }

    /**
     * @param  array<string, mixed>  $atribut
     */
    private function percobaan(array $atribut = [], ?User $user = null): LoginAttempt
    {
        $attempt = new LoginAttempt([
            'guard' => 'web',
            'successful' => true,
            'blocked' => false,
            'ip_address' => '203.0.113.10',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0 Safari/537.36',
            'risk_score' => 0,
            'risk_level' => 'low',
            'reasons' => [],
            ...$atribut,
        ]);

        if ($user) {
            $attempt->authenticatable()->associate($user);
        }

        $attempt->save();

        return $attempt;
    }

    public function test_paket_disetel_hanya_mencatat(): void
    {
        $this->assertSame(MonitorOnlyPreset::class, config('suspicious-login.preset'));
    }

    public function test_hanya_superadmin_yang_bisa_membuka_keamanan_login(): void
    {
        $this->get('/superadmin/keamanan-login')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/superadmin/keamanan-login')->assertForbidden();
    }

    public function test_menu_keamanan_login_ada_di_grup_pengaturan(): void
    {
        $this->actingAs($this->superadmin())->get('/superadmin/keamanan-login')->assertInertia(fn (Assert $page) => $page
            ->component('superadmin/KeamananLogin')
            ->where('navigasi', fn ($navigasi) => collect(collect($navigasi)->firstWhere('grup', 'Pengaturan')['item'])
                ->contains(fn ($item) => $item['label'] === 'Keamanan Login' && $item['inertia'] === true)));
    }

    public function test_percobaan_login_ditampilkan_dengan_risiko_alasan_dan_tenant(): void
    {
        $admin = $this->superadmin();
        $tenant = Tenant::factory()->create(['nama_bisnis' => 'Arena Uji', 'domain' => 'arena.test']);
        $staf = User::factory()->create(['name' => 'Budi Staf', 'email' => 'budi@arena.test']);

        $this->percobaan([
            'risk_score' => 85,
            'risk_level' => 'high',
            'country_code' => 'SG',
            'city' => 'Singapore',
            'reasons' => [
                ['check' => NewDeviceCheck::class, 'score' => 25, 'reason' => 'The login came from a new device.'],
                ['check' => ImpossibleTravelCheck::class, 'score' => 60, 'reason' => 'Travel from Jakarta was too fast.'],
            ],
            'properties' => ['tenant_id' => $tenant->id, 'host' => 'arena.test'],
        ], $staf);

        $this->actingAs($admin)->get('/superadmin/keamanan-login')->assertInertia(fn (Assert $page) => $page
            ->component('superadmin/KeamananLogin')
            ->has('daftar.data', 1)
            ->where('daftar.data.0.pengguna.nama', 'Budi Staf')
            ->where('daftar.data.0.pengguna.superadmin', false)
            ->where('daftar.data.0.tenant', 'Arena Uji')
            ->where('daftar.data.0.host', 'arena.test')
            ->where('daftar.data.0.risiko', 'high')
            ->where('daftar.data.0.labelRisiko', 'Tinggi')
            ->where('daftar.data.0.skor', 85)
            ->where('daftar.data.0.lokasi', 'Singapore, Singapura')
            ->where('daftar.data.0.perangkat', 'Chrome di Windows')
            ->where('daftar.data.0.alasan.0.label', 'Perangkat baru')
            ->where('daftar.data.0.alasan.1.label', 'Pindah lokasi terlalu cepat')
            ->where('daftar.data.0.alasan.1.skor', 60)
            ->where('ringkasan.risikoTinggi7Hari', 1)
            ->where('ringkasan.mencurigakan7Hari', 1));
    }

    public function test_filter_jenis_dan_pencarian(): void
    {
        $admin = $this->superadmin();
        $budi = User::factory()->create(['name' => 'Budi', 'email' => 'budi@contoh.test']);

        $this->percobaan(['risk_score' => 10, 'risk_level' => 'low'], $budi);
        $this->percobaan(['risk_score' => 45, 'risk_level' => 'medium', 'ip_address' => '198.51.100.7'], $budi);
        $this->percobaan(['risk_score' => 75, 'risk_level' => 'high']);
        $this->percobaan(['successful' => false, 'risk_score' => null, 'risk_level' => null, 'reasons' => null, 'identifier' => 'penyusup@luar.test']);

        $total = fn (string $query) => $this->actingAs($admin)->get('/superadmin/keamanan-login?'.$query)->viewData('page')['props']['daftar']['total'];

        $this->assertSame(4, $total(''));
        $this->assertSame(2, $total('jenis=mencurigakan'));
        $this->assertSame(1, $total('jenis=risiko_tinggi'));
        $this->assertSame(1, $total('jenis=gagal'));
        $this->assertSame(3, $total('jenis=berhasil'));
        $this->assertSame(2, $total('q=budi%40contoh'));
        $this->assertSame(1, $total('q=198.51.100'));
        $this->assertSame(1, $total('q=penyusup'));
        $this->assertSame(0, $total('q=%25'));
        // Nilai filter yang tidak dikenal kembali ke "semua".
        $this->assertSame(4, $total('jenis=asal'));
    }

    public function test_login_berhasil_di_domain_tenant_dicatat_dengan_tenant(): void
    {
        $tenant = Tenant::factory()->create(['domain' => 'bisnis.test', 'status_aktif' => true]);
        $user = User::factory()->create();
        Staf::factory()->create(['tenant_id' => $tenant->id, 'user_id' => $user->id, 'role' => 'owner']);

        $this->post('http://bisnis.test/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertAuthenticated();
        $attempt = LoginAttempt::sole();
        $this->assertTrue($attempt->successful);
        $this->assertTrue($attempt->authenticatable->is($user));
        $this->assertSame($tenant->id, $attempt->getProperty('tenant_id'));
        $this->assertSame('bisnis.test', $attempt->getProperty('host'));
        $this->assertNotNull($attempt->risk_level);
    }

    public function test_login_gagal_dicatat_tanpa_kata_sandi(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah-sekali']);

        $this->assertGuest();
        $attempt = LoginAttempt::sole();
        $this->assertFalse($attempt->successful);
        $this->assertSame($user->email, $attempt->identifier);
        $this->assertStringNotContainsString('salah-sekali', json_encode($attempt->toArray()));
    }

    public function test_perangkat_dan_label_pemeriksaan_mudah_dibaca(): void
    {
        $layanan = app(KeamananLoginService::class);

        $this->assertSame('Safari di iPhone', $layanan->perangkat('Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1'));
        $this->assertSame('Edge di Windows', $layanan->perangkat('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0 Safari/537.36 Edg/140.0'));
        $this->assertSame('Skrip atau browser otomatis', $layanan->perangkat('curl/8.5.0'));
        $this->assertSame('Tidak diketahui', $layanan->perangkat(null));
        $this->assertSame('Perangkat baru', $layanan->labelPemeriksaan(NewDeviceCheck::class));
        $this->assertSame('PemeriksaanSendiri', $layanan->labelPemeriksaan('App\\SuspiciousLogin\\PemeriksaanSendiri'));
    }
}
