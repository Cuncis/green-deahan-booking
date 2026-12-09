<?php

namespace Tests\Feature;

use App\Exceptions\DokuException;
use App\Models\Booking;
use App\Models\Cabang;
use App\Models\Customer;
use App\Models\JadwalSlot;
use App\Models\Lapangan;
use App\Models\Tenant;
use App\Services\DokuService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * PaymentService dan DokuService: isi permintaan DOKU Checkout, tanda tangan,
 * dan pengaman sandbox. Panggilan ke DOKU dipalsukan dengan Http::fake().
 */
class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    private const URL_CHECKOUT = 'https://api-sandbox.doku.com/checkout/v1/payment';

    private function buatBooking(): Booking
    {
        $tenant = Tenant::where('domain', 'localhost')->firstOrFail();
        $cabang = Cabang::factory()->create(['tenant_id' => $tenant->id]);
        $lapangan = Lapangan::factory()->create(['tenant_id' => $tenant->id, 'cabang_id' => $cabang->id, 'nama' => 'Lapangan Futsal A']);
        $slot = JadwalSlot::factory()->create(['tenant_id' => $tenant->id, 'lapangan_id' => $lapangan->id, 'harga' => 100000]);
        $customer = Customer::factory()->create(['nama' => 'Budi Santoso 2', 'no_telepon' => '081234567890', 'email' => null]);

        return Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'slot_id' => $slot->id,
            'customer_id' => $customer->id,
            'total_bayar' => 100000,
        ]);
    }

    private function fakeCheckoutBerhasil(): void
    {
        Http::fake([self::URL_CHECKOUT => Http::response([
            'message' => ['SUCCESS'],
            'response' => ['payment' => ['token_id' => 'token-1', 'url' => 'https://sandbox.doku.com/checkout-link-v2/token-1']],
        ])]);
    }

    public function test_booking_mengirim_invoice_nominal_dan_pelanggan_ke_doku_lalu_mengembalikan_url(): void
    {
        $this->fakeCheckoutBerhasil();
        $booking = $this->buatBooking();

        $hasil = app(PaymentService::class)->createTransaction($booking, 'https://tenant.test/?kode_booking='.$booking->kode_booking);

        $this->assertSame('https://sandbox.doku.com/checkout-link-v2/token-1', $hasil['redirect_url']);
        Http::assertSent(function (HttpRequest $request) use ($booking) {
            $body = $request->data();

            return $request->url() === self::URL_CHECKOUT
                && $body['order']['invoice_number'] === $booking->kode_booking
                && $body['order']['amount'] === 100000
                && $body['order']['callback_url'] === 'https://tenant.test/?kode_booking='.$booking->kode_booking
                && $body['order']['line_items'][0]['price'] === 100000
                && $body['payment']['payment_due_date'] === PaymentService::MENIT_BERLAKU
                && $body['customer']['name'] === 'Budi Santoso'
                && $body['customer']['phone'] === '6281234567890'
                && ! array_key_exists('email', $body['customer']);
        });
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_permintaan_ke_doku_ditandatangani_atas_body_yang_dikirim(): void
    {
        $this->fakeCheckoutBerhasil();
        $booking = $this->buatBooking();

        app(PaymentService::class)->createTransaction($booking, 'https://tenant.test/');

        Http::assertSent(function (HttpRequest $request) {
            $harapan = DokuService::tandaTangan(
                'TEST-CLIENT-ID',
                $request->header('Request-Id')[0],
                $request->header('Request-Timestamp')[0],
                '/checkout/v1/payment',
                $request->body(),
                'test-doku-secret-key',
            );

            return $request->header('Client-Id')[0] === 'TEST-CLIENT-ID'
                && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/', $request->header('Request-Timestamp')[0]) === 1
                && $request->header('Signature')[0] === $harapan;
        });
    }

    public function test_respons_doku_tanpa_url_dianggap_gagal(): void
    {
        Http::fake([self::URL_CHECKOUT => Http::response(['message' => ['SUCCESS'], 'response' => ['payment' => []]])]);

        $this->expectException(DokuException::class);

        app(PaymentService::class)->createTransaction($this->buatBooking(), 'https://tenant.test/');
    }

    public function test_doku_menolak_permintaan_pesannya_diteruskan_tanpa_secret_key(): void
    {
        Http::fake([self::URL_CHECKOUT => Http::response(['error_messages' => ['order.invoice_number must be filled']], 400)]);

        try {
            app(PaymentService::class)->createTransaction($this->buatBooking(), 'https://tenant.test/');
            $this->fail('Seharusnya DokuException.');
        } catch (DokuException $galat) {
            $this->assertStringContainsString('HTTP 400', $galat->getMessage());
            $this->assertStringContainsString('invoice_number', $galat->getMessage());
            $this->assertStringNotContainsString('test-doku-secret-key', $galat->getMessage());
        }
    }

    public function test_mode_sandbox_menolak_memanggil_server_produksi(): void
    {
        Http::fake();
        config(['doku.env' => 'sandbox', 'doku.base_url' => 'https://api.doku.com']);

        try {
            app(DokuService::class)->cekStatus('BK-1');
            $this->fail('Seharusnya DokuException.');
        } catch (DokuException $galat) {
            $this->assertStringContainsString('server produksi', $galat->getMessage());
        }

        Http::assertNothingSent();
    }

    public function test_tanpa_kredensial_tidak_memanggil_doku(): void
    {
        Http::fake();
        config(['doku.secret_key' => '']);

        $this->expectException(DokuException::class);

        try {
            app(DokuService::class)->cekStatus('BK-1');
        } finally {
            Http::assertNothingSent();
        }
    }

    public function test_cek_status_membaca_status_dan_nominal(): void
    {
        Http::fake(['https://api-sandbox.doku.com/orders/v1/status/BK-1' => Http::response([
            'order' => ['invoice_number' => 'BK-1', 'amount' => '150000'],
            'transaction' => ['status' => 'SUCCESS'],
        ])]);

        $this->assertSame(['status' => 'SUCCESS', 'jumlah' => 150000], app(DokuService::class)->cekStatus('BK-1'));
        Http::assertSent(fn (HttpRequest $request) => $request->method() === 'GET'
            && $request->header('Signature')[0] === DokuService::tandaTangan('TEST-CLIENT-ID', $request->header('Request-Id')[0], $request->header('Request-Timestamp')[0], '/orders/v1/status/BK-1', null, 'test-doku-secret-key'));
    }

    public function test_pengaman_sandbox_mengenali_host_produksi_dengan_huruf_besar_atau_titik_di_ujung(): void
    {
        $this->assertTrue(DokuService::hostProduksi('https://API.DOKU.COM'));
        $this->assertTrue(DokuService::hostProduksi('https://api.doku.com./'));
        $this->assertFalse(DokuService::hostProduksi('https://api-sandbox.doku.com'));
    }
}
