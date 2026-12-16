<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Cabang;
use App\Models\Customer;
use App\Models\Lapangan;
use App\Models\Tenant;
use App\Models\TenantFitur;
use App\Models\Ulasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Profil halaman booking publik: deskripsi, kontak, media sosial,
 * fasilitas, lokasi, ulasan, serta syarat dan kebijakan pembatalan.
 */
class HalamanBookingProfilTest extends TestCase
{
    use RefreshDatabase;

    private function tenant(string $paket = 'premium'): Tenant
    {
        $tenant = Tenant::where('domain', 'localhost')->firstOrFail();
        TenantFitur::create(array_merge(['tenant_id' => $tenant->id], TenantFitur::presetUntukPaket($paket)));

        return $tenant;
    }

    private function cabangDenganLapangan(Tenant $tenant, array $cabang = []): Cabang
    {
        $hasil = Cabang::factory()->create(array_merge(['tenant_id' => $tenant->id, 'jam_buka' => '07:00', 'jam_tutup' => '23:00'], $cabang));
        Lapangan::factory()->create(['tenant_id' => $tenant->id, 'cabang_id' => $hasil->id, 'status_aktif' => true]);

        return $hasil;
    }

    private function ulasan(Tenant $tenant, int $rating, ?string $komentar, string $namaCustomer = 'budi santoso'): Ulasan
    {
        $customer = Customer::factory()->create(['nama' => $namaCustomer]);
        $booking = Booking::factory()->create(['tenant_id' => $tenant->id, 'customer_id' => $customer->id]);

        return Ulasan::create([
            'tenant_id' => $tenant->id,
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'rating' => $rating,
            'komentar' => $komentar,
        ]);
    }

    public function test_profil_halaman_dikirim_ke_halaman_booking(): void
    {
        $tenant = $this->tenant('basic');
        $tenant->update([
            'deskripsi' => 'Lapangan futsal indoor di tengah kota.',
            'email_publik' => 'halo@arena.test',
            'sosial_media' => ['instagram' => 'https://instagram.com/arena', 'youtube' => 'https://youtube.com/@arena'],
            'fasilitas' => ['wifi', 'parkir', 'tidak_dikenal'],
            'syarat_ketentuan' => 'Datang 10 menit sebelum main.',
            'kebijakan_pembatalan' => null,
        ]);
        $this->cabangDenganLapangan($tenant, ['alamat' => 'Jl. Merdeka 12', 'kota' => 'Bandung', 'lat' => -6.9147, 'lng' => 107.6098]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Booking')
                ->where('bisnis.deskripsi', 'Lapangan futsal indoor di tengah kota.')
                ->where('bisnis.email', 'halo@arena.test')
                ->where('bisnis.sosialMedia', ['instagram' => 'https://instagram.com/arena', 'youtube' => 'https://youtube.com/@arena'])
                ->where('fasilitas', [
                    ['kunci' => 'parkir', 'label' => 'Parkir luas'],
                    ['kunci' => 'wifi', 'label' => 'Wi-Fi'],
                ])
                ->has('lokasi', 1)
                ->where('lokasi.0.alamat', 'Jl. Merdeka 12')
                ->where('lokasi.0.kota', 'Bandung')
                ->where('lokasi.0.lat', -6.9147)
                ->where('lokasi.0.jamBuka', '07:00')
                ->where('lokasi.0.jamTutup', '23:00')
                ->where('dokumen.syarat', 'Datang 10 menit sebelum main.')
                ->where('dokumen.pembatalan', null)
                ->where('ulasan', null)
            );
    }

    public function test_profil_kosong_tidak_error(): void
    {
        $tenant = $this->tenant('basic');
        $this->cabangDenganLapangan($tenant);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('bisnis.deskripsi', null)
                ->where('bisnis.email', null)
                ->where('bisnis.sosialMedia', [])
                ->where('fasilitas', [])
                ->where('dokumen', ['syarat' => null, 'pembatalan' => null])
            );
    }

    public function test_ulasan_bagus_tampil_dengan_nama_disingkat(): void
    {
        $tenant = $this->tenant('pro');
        $this->cabangDenganLapangan($tenant);
        $this->ulasan($tenant, 5, 'Lapangannya bersih, booking gampang.', 'budi santoso wijaya');
        $this->ulasan($tenant, 3, 'Biasa saja.');
        $this->ulasan($tenant, 5, null);
        $this->ulasan($tenant, 4, '   ');

        $tenantLain = Tenant::factory()->create();
        $this->ulasan($tenantLain, 5, 'Ulasan tenant lain.');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('ulasan', 1)
                ->where('ulasan.0.rating', 5)
                ->where('ulasan.0.komentar', 'Lapangannya bersih, booking gampang.')
                ->where('ulasan.0.nama', 'Budi S.')
            )
            ->assertDontSee('budi santoso wijaya')
            ->assertDontSee('Ulasan tenant lain.');
    }

    public function test_ulasan_tidak_tampil_tanpa_fitur_rating_ulasan(): void
    {
        $tenant = $this->tenant('basic');
        $this->cabangDenganLapangan($tenant);
        $this->ulasan($tenant, 5, 'Mantap.');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('ulasan', null));
    }

    public function test_multi_cabang_menampilkan_semua_cabang_yang_punya_lapangan(): void
    {
        $tenant = $this->tenant('premium');
        $this->cabangDenganLapangan($tenant, ['nama_cabang' => 'A Pusat']);
        $this->cabangDenganLapangan($tenant, ['nama_cabang' => 'B Timur']);
        Cabang::factory()->create(['tenant_id' => $tenant->id, 'nama_cabang' => 'C Kosong']);
        $this->cabangDenganLapangan($tenant, ['nama_cabang' => 'D Tutup', 'status_aktif' => false]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('lokasi', 2)
                ->where('lokasi.0.nama', 'A Pusat')
                ->where('lokasi.1.nama', 'B Timur')
            );
    }

    public function test_tanpa_multi_cabang_hanya_satu_lokasi(): void
    {
        $tenant = $this->tenant('pro');
        $this->cabangDenganLapangan($tenant, ['nama_cabang' => 'A Pusat']);
        $this->cabangDenganLapangan($tenant, ['nama_cabang' => 'B Timur']);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('lokasi', 1)->where('lokasi.0.nama', 'A Pusat'));
    }
}
