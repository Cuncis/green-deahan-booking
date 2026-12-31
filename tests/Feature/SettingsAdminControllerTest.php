<?php

namespace Tests\Feature;

use App\Models\Cabang;
use App\Models\Lapangan;
use App\Models\Staf;
use App\Models\Tenant;
use App\Models\TenantFitur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SettingsAdminControllerTest extends TestCase
{
    use RefreshDatabase;

    private function tenant(): Tenant
    {
        return Tenant::where('domain', 'localhost')->firstOrFail();
    }

    private function staf(Tenant $tenant): User
    {
        $user = User::factory()->create();

        Staf::create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'status_aktif' => true,
        ]);

        return $user;
    }

    public function test_admin_bisa_lihat_halaman_pengaturan(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);

        $response = $this->actingAs($user)->get(route('admin.pengaturan'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('admin/Pengaturan')
            ->where('profil.nama_bisnis', $tenant->nama_bisnis)
            ->where('simpanUrl', route('admin.pengaturan.update'))
            ->has('cabang')
            ->has('multiCabang')
        );
    }

    public function test_admin_bisa_update_profil_bisnis_dan_cabang_default(): void
    {
        Storage::fake('public');

        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id, 'jam_buka' => '08:00', 'jam_tutup' => '22:00']);

        $response = $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => 'Nama Bisnis Baru',
            'whatsapp_admin' => '628111222333',
            'email_admin' => 'admin@example.com',
            'jam_buka' => '07:00',
            'jam_tutup' => '23:00',
        ]);

        $response->assertRedirect(route('admin.pengaturan'));
        $response->assertSessionHas('success');

        $tenant->refresh();
        $this->assertSame('Nama Bisnis Baru', $tenant->nama_bisnis);
        $this->assertSame('628111222333', $tenant->whatsapp_admin);
        $this->assertSame('admin@example.com', $tenant->email_admin);

        $cabang->refresh();
        $this->assertSame('07:00', $cabang->jam_buka);
        $this->assertSame('23:00', $cabang->jam_tutup);
    }

    public function test_warna_logo_terpisah_dari_tema(): void
    {
        $tenant = $this->tenant();
        $tenantLain = Tenant::factory()->create(['domain' => 'tenant-lain.test']);
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id, 'jam_buka' => '08:00', 'jam_tutup' => '22:00']);
        $isian = [
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => '628111222333',
            'jam_buka' => '08:00',
            'jam_tutup' => '22:00',
        ];

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [...$isian, 'warna_logo' => '#FF0000'])->assertSessionHasNoErrors();

        $tenant->refresh();
        $this->assertSame('#FF0000', $tenant->warna_logo);
        $this->assertNull($tenantLain->refresh()->warna_logo);

        // Tanpa isian warna_logo, pilihan lama tetap; nilai tidak sah ditolak.
        $this->put(route('admin.pengaturan.update'), $isian)->assertSessionHasNoErrors();
        $this->assertSame('#FF0000', $tenant->refresh()->warna_logo);
        $this->put(route('admin.pengaturan.update'), [...$isian, 'warna_logo' => 'merah'])->assertSessionHasErrors('warna_logo');

        // Dikosongkan: kembali mengikuti tema.
        $this->put(route('admin.pengaturan.update'), [...$isian, 'warna_logo' => ''])->assertSessionHasNoErrors();
        $this->assertNull($tenant->refresh()->warna_logo);
        $this->get(route('admin.pengaturan'))->assertInertia(fn ($page) => $page
            ->where('profil.warna_logo', null)
            ->where('tenant.warnaLogo', null));
    }

    public function test_tema_warna_disimpan_dan_bisa_kembali_ke_bawaan(): void
    {
        $tenant = $this->tenant();
        $tenant->update(['warna_utama' => '#FF0000']);
        $tenantLain = Tenant::factory()->create(['domain' => 'tenant-lain.test']);
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id, 'jam_buka' => '08:00', 'jam_tutup' => '22:00']);
        $kunci = array_key_first(config('tema_warna'));

        // Warna lama tetap dipakai sampai tenant memilih tema.
        $this->actingAs($user)->put(route('admin.pengaturan.update'), $this->isianMinimal($tenant))->assertSessionHasNoErrors();
        $this->assertSame('#FF0000', $tenant->refresh()->warna_utama);
        $this->get(route('admin.pengaturan'))->assertInertia(fn ($page) => $page
            ->where('profil.tema_warna', null)
            ->has('pilihanTema', count(config('tema_warna'))));

        $this->put(route('admin.pengaturan.update'), [...$this->isianMinimal($tenant), 'tema_warna' => $kunci])->assertSessionHasNoErrors();
        $this->assertSame($kunci, $tenant->refresh()->tema_warna);
        $this->assertNull($tenantLain->refresh()->tema_warna);
        $this->get(route('admin.pengaturan'))->assertInertia(fn ($page) => $page->where('tenant.tema', $kunci));

        $this->put(route('admin.pengaturan.update'), [...$this->isianMinimal($tenant), 'tema_warna' => 'bawaan'])->assertSessionHasNoErrors();
        $this->assertNull($tenant->refresh()->tema_warna);
        $this->assertSame(Tenant::WARNA_BAWAAN, $tenant->warna_utama);
    }

    public function test_jam_operasional_setengah_jam_dari_pilihan_dropdown_tersimpan(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id, 'jam_buka' => '08:00', 'jam_tutup' => '22:00']);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => '628111222333',
            'jam_buka' => '06:30',
            'jam_tutup' => '23:30',
        ])->assertSessionHasNoErrors();

        $cabang->refresh();
        $this->assertSame('06:30', substr($cabang->jam_buka, 0, 5));
        $this->assertSame('23:30', substr($cabang->jam_tutup, 0, 5));

        $this->actingAs($user)->get(route('admin.pengaturan'))->assertInertia(fn ($page) => $page
            ->where('cabang.0.jam_buka', '06:30')
            ->where('cabang.0.jam_tutup', '23:30')
        );
    }

    public function test_admin_bisa_upload_logo(): void
    {
        Storage::fake('public');

        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id]);

        // Form React mengirim multipart POST dengan _method=put (method spoofing).
        $response = $this->actingAs($user)->post(route('admin.pengaturan.update'), [
            '_method' => 'put',
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => $tenant->whatsapp_admin ?? '628111222333',
            'jam_buka' => '08:00',
            'jam_tutup' => '22:00',
            'logo' => UploadedFile::fake()->image('logo.jpg'),
        ]);

        $response->assertRedirect(route('admin.pengaturan'));
        $this->assertNotNull($tenant->fresh()->logo_url);
    }

    /**
     * @return array<string, mixed>
     */
    private function isianMinimal(Tenant $tenant): array
    {
        return [
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => '628111222333',
            'jam_buka' => '08:00',
            'jam_tutup' => '22:00',
        ];
    }

    public function test_admin_bisa_pilih_logo_siap_pakai_dan_kembali_ke_huruf_awal(): void
    {
        Storage::fake('public');
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id]);
        Storage::disk('public')->put('logo/lama.jpg', 'x');
        $tenant->update(['logo_url' => 'http://localhost/storage/logo/lama.jpg']);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [...$this->isianMinimal($tenant), 'logo_siap_pakai' => 'kok'])
            ->assertSessionHasNoErrors();

        $this->assertSame('/logo-siap-pakai/kok.svg', $tenant->fresh()->logo_url);
        Storage::disk('public')->assertMissing('logo/lama.jpg');
        $this->get(route('admin.pengaturan'))->assertInertia(fn ($page) => $page
            ->where('profil.logoSiapPakai', 'kok')
            ->where('tenant.logoUrl', '/logo-siap-pakai/kok.svg')
            ->where('tenant.logoSimbol', true)
            ->has('pilihanLogo', count(Tenant::LOGO_SIAP_PAKAI)));
        $this->get('/')->assertInertia(fn ($page) => $page
            ->where('bisnis.logoUrl', '/logo-siap-pakai/kok.svg')
            ->where('bisnis.logoSimbol', true));

        // Simpan tanpa menyentuh logo tidak mengubah pilihan.
        $this->put(route('admin.pengaturan.update'), $this->isianMinimal($tenant))->assertSessionHasNoErrors();
        $this->assertSame('kok', $tenant->fresh()->logoSiapPakai());

        $this->put(route('admin.pengaturan.update'), [...$this->isianMinimal($tenant), 'logo_siap_pakai' => 'huruf'])->assertSessionHasNoErrors();
        $this->assertNull($tenant->fresh()->logo_url);
    }

    public function test_contoh_halaman_booking_memakai_data_tenant_sendiri(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id]);
        $lapangan = Lapangan::factory()->create(['tenant_id' => $tenant->id, 'cabang_id' => $cabang->id, 'status_aktif' => true]);
        $tenantLain = Tenant::factory()->create();
        Lapangan::factory()->create([
            'tenant_id' => $tenantLain->id,
            'cabang_id' => Cabang::factory()->create(['tenant_id' => $tenantLain->id])->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($user)->get(route('admin.pengaturan.contoh', ['kode_booking' => 'GD-123']))
            ->assertOk()
            ->assertViewIs('booking')
            ->assertInertia(fn ($page) => $page
                ->component('Contoh', false)
                ->where('bisnis.nama', $tenant->nama_bisnis)
                ->has('lapangan', 1)
                ->where('lapangan.0.id', $lapangan->id)
                ->where('kodeBookingKembali', null));
    }

    public function test_contoh_halaman_booking_tidak_bisa_dibuka_tanpa_login(): void
    {
        $this->tenant();

        $this->get(route('admin.pengaturan.contoh'))->assertRedirect(route('login'));
    }

    public function test_logo_siap_pakai_di_luar_daftar_ditolak(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [...$this->isianMinimal($tenant), 'logo_siap_pakai' => '../../rahasia'])
            ->assertSessionHasErrors('logo_siap_pakai');
        $this->assertNull($tenant->fresh()->logo_url);
    }

    public function test_setiap_logo_siap_pakai_punya_berkas(): void
    {
        foreach (array_keys(Tenant::LOGO_SIAP_PAKAI) as $kunci) {
            $this->assertFileExists(public_path(Tenant::alamatLogoSiapPakai($kunci)));
        }
    }

    public function test_update_gagal_kalau_format_warna_tidak_valid(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id]);

        $response = $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => '628111222333',
            'tema_warna' => 'bukan-tema',
            'jam_buka' => '08:00',
            'jam_tutup' => '22:00',
        ]);

        $response->assertSessionHasErrors('tema_warna');
    }

    public function test_premium_bisa_update_beberapa_cabang_sekaligus(): void
    {
        $tenant = $this->tenant();
        TenantFitur::create(array_merge(
            ['tenant_id' => $tenant->id],
            TenantFitur::presetUntukPaket('premium'),
        ));
        $user = $this->staf($tenant);

        $cabangA = Cabang::factory()->create(['tenant_id' => $tenant->id, 'nama_cabang' => 'Cabang A']);
        $cabangB = Cabang::factory()->create(['tenant_id' => $tenant->id, 'nama_cabang' => 'Cabang B']);

        $response = $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => '628111222333',
            'cabang' => [
                $cabangA->id => ['nama_cabang' => 'Cabang A Baru', 'alamat' => 'Jl. A', 'kota' => 'Jakarta', 'jam_buka' => '08:00', 'jam_tutup' => '22:00'],
                $cabangB->id => ['nama_cabang' => 'Cabang B Baru', 'alamat' => 'Jl. B', 'kota' => 'Bekasi', 'jam_buka' => '09:00', 'jam_tutup' => '21:00'],
            ],
        ]);

        $response->assertRedirect(route('admin.pengaturan'));
        $this->assertSame('Cabang A Baru', $cabangA->fresh()->nama_cabang);
        $this->assertSame('Cabang B Baru', $cabangB->fresh()->nama_cabang);
    }

    public function test_premium_tidak_bisa_update_cabang_tenant_lain_lewat_id_asing(): void
    {
        $tenant = $this->tenant();
        TenantFitur::create(array_merge(
            ['tenant_id' => $tenant->id],
            TenantFitur::presetUntukPaket('premium'),
        ));
        $user = $this->staf($tenant);
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id]);

        $tenantLain = Tenant::factory()->create(['domain' => 'tenant-lain.test']);
        $cabangLain = Cabang::factory()->create(['tenant_id' => $tenantLain->id, 'nama_cabang' => 'Milik Tenant Lain']);

        $response = $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => $tenant->nama_bisnis,
            'whatsapp_admin' => '628111222333',
            'cabang' => [
                $cabang->id => ['nama_cabang' => 'Cabang Sendiri', 'alamat' => 'Jl. A', 'kota' => 'Jakarta', 'jam_buka' => '08:00', 'jam_tutup' => '22:00'],
                $cabangLain->id => ['nama_cabang' => 'Coba Diubah', 'alamat' => 'Jl. B', 'kota' => 'Bekasi', 'jam_buka' => '09:00', 'jam_tutup' => '21:00'],
            ],
        ]);

        $response->assertRedirect(route('admin.pengaturan'));
        $this->assertSame('Milik Tenant Lain', $cabangLain->fresh()->nama_cabang);
    }

    public function test_admin_bisa_simpan_profil_halaman_booking(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id, 'alamat' => 'Alamat lama', 'kota' => 'Kota lama']);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => 'Arena',
            'whatsapp_admin' => '628111222333',
            'jam_buka' => '07:00',
            'jam_tutup' => '23:00',
            'alamat' => 'Jl. Merdeka 12',
            'kota' => 'Bandung',
            'deskripsi' => 'Lapangan futsal indoor.',
            'email_publik' => 'halo@arena.test',
            'sosial_media' => ['instagram' => 'https://instagram.com/arena', 'facebook' => '', 'tiktok' => null],
            'fasilitas' => ['wifi', 'parkir', 'wifi'],
            'syarat_ketentuan' => "Datang 10 menit lebih awal.\nDilarang merokok.",
            'kebijakan_pembatalan' => 'Batal lebih dari 24 jam, uang kembali penuh.',
        ])->assertRedirect(route('admin.pengaturan'))->assertSessionHasNoErrors();

        $tenant->refresh();
        $this->assertSame('Lapangan futsal indoor.', $tenant->deskripsi);
        $this->assertSame('halo@arena.test', $tenant->email_publik);
        $this->assertSame(['instagram' => 'https://instagram.com/arena'], $tenant->sosial_media);
        $this->assertSame(['wifi', 'parkir'], $tenant->fasilitas);
        $this->assertSame("Datang 10 menit lebih awal.\nDilarang merokok.", $tenant->syarat_ketentuan);
        $this->assertSame('Batal lebih dari 24 jam, uang kembali penuh.', $tenant->kebijakan_pembatalan);

        $cabang->refresh();
        $this->assertSame('Jl. Merdeka 12', $cabang->alamat);
        $this->assertSame('Bandung', $cabang->kota);

        $this->actingAs($user)->get(route('admin.pengaturan'))->assertInertia(fn (Assert $page) => $page
            ->where('halaman.deskripsi', 'Lapangan futsal indoor.')
            ->where('halaman.sosial_media.instagram', 'https://instagram.com/arena')
            ->where('halaman.sosial_media.youtube', '')
            ->where('halaman.fasilitas', ['parkir', 'wifi'])
            ->has('pilihanFasilitas', count(Tenant::DAFTAR_FASILITAS))
            ->has('pilihanSosialMedia', count(Tenant::SOSIAL_MEDIA))
        );
    }

    public function test_mengosongkan_profil_halaman_booking_menghapus_isinya(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id, 'alamat' => 'Alamat lama', 'kota' => 'Kota lama']);
        $tenant->update(['deskripsi' => 'Lama', 'fasilitas' => ['wifi'], 'sosial_media' => ['x' => 'https://x.com/arena']]);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => 'Arena',
            'whatsapp_admin' => '628111222333',
            'jam_buka' => '07:00',
            'jam_tutup' => '23:00',
            'alamat' => '',
            'kota' => '',
        ])->assertSessionHasNoErrors();

        $tenant->refresh();
        $this->assertNull($tenant->deskripsi);
        $this->assertNull($tenant->fasilitas);
        $this->assertNull($tenant->sosial_media);

        // Alamat dan kota wajib di tabel cabang, isian kosong tidak menimpanya.
        $cabang->refresh();
        $this->assertSame('Alamat lama', $cabang->alamat);
        $this->assertSame('Kota lama', $cabang->kota);
    }

    public function test_fasilitas_dan_link_sosial_media_divalidasi(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => 'Arena',
            'whatsapp_admin' => '628111222333',
            'jam_buka' => '07:00',
            'jam_tutup' => '23:00',
            'fasilitas' => ['kolam_renang'],
            'sosial_media' => ['instagram' => 'javascript:alert(1)'],
            'email_publik' => 'bukan-email',
        ])->assertSessionHasErrors(['fasilitas.0', 'sosial_media.instagram', 'email_publik']);

        $this->assertNull($tenant->fresh()->fasilitas);
    }

    public function test_profil_tidak_tersimpan_kalau_jam_cabang_tidak_valid(): void
    {
        $tenant = $this->tenant();
        $user = $this->staf($tenant);
        Cabang::factory()->create(['tenant_id' => $tenant->id]);
        $tenant->update(['deskripsi' => 'Lama']);

        $this->actingAs($user)->put(route('admin.pengaturan.update'), [
            'nama_bisnis' => 'Nama Baru',
            'whatsapp_admin' => '628111222333',
            'deskripsi' => 'Baru',
            'jam_buka' => '22:00',
            'jam_tutup' => '07:00',
        ])->assertSessionHasErrors('jam_tutup');

        $tenant->refresh();
        $this->assertNotSame('Nama Baru', $tenant->nama_bisnis);
        $this->assertSame('Lama', $tenant->deskripsi);
    }
}
