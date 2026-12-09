<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Order;
use App\Models\Tenant;

/**
 * Pembuatan halaman pembayaran DOKU Checkout. Customer diarahkan ke halaman
 * hosted DOKU dan bebas memilih metode apa pun yang aktif di akun merchant
 * (QRIS, VA, e-wallet, dst), bukan metode yang ditentukan dari sisi kita.
 *
 * Kode invoice yang dikirim ke DOKU adalah kode milik kita (BK... booking,
 * TNT... pendaftaran tenant, PRP... perpanjangan, GD-... pesanan toko).
 * PembayaranController::webhook() mencocokkan notifikasi kembali lewat kode
 * itu, jadi tidak perlu data tambahan seperti extraData.
 */
class PaymentService
{
    /**
     * Invoice booking dan langganan baru berlaku 2 jam.
     */
    public const MENIT_BERLAKU = 120;

    /**
     * Invoice perpanjangan berlaku 30 hari supaya link yang sama masih bisa
     * dipakai selama jendela pengingat (14 hari) sampai masa tenggang
     * (7 hari) berjalan, lihat NonaktifkanTenantKadaluarsa.
     */
    public const MENIT_BERLAKU_PERPANJANGAN = 30 * 24 * 60;

    /**
     * Pembayaran::create() sengaja TIDAK dipanggil di sini karena metode
     * pembayaran yang sebenarnya baru diketahui setelah customer memilihnya
     * di halaman DOKU; barisnya dibuat oleh PembayaranController::webhook().
     *
     * @return array{redirect_url: ?string}
     */
    public function createTransaction(Booking $booking, string $finishRedirectUrl): array
    {
        $customer = $booking->customer;
        $lapangan = $booking->slot->lapangan;

        return $this->buatHalamanBayar([
            'invoice' => $booking->kode_booking,
            'jumlah' => (int) $booking->total_bayar,
            'deskripsi' => 'Booking '.$lapangan->nama,
            'callback_url' => $finishRedirectUrl,
            'menit_berlaku' => self::MENIT_BERLAKU,
            'pelanggan' => ['nama' => (string) $customer->nama, 'email' => $customer->email, 'telepon' => $customer->no_telepon],
        ]);
    }

    /**
     * Langganan tahunan tenant baru. Aktivasi otomatis lewat
     * PembayaranController::prosesWebhookLangganan().
     *
     * @return array{redirect_url: ?string}
     */
    public function createLanggananTransaction(Tenant $tenant, int $jumlah, string $finishRedirectUrl): array
    {
        return $this->buatHalamanBayar([
            'invoice' => $tenant->kode_pendaftaran,
            'jumlah' => $jumlah,
            'deskripsi' => 'Langganan paket '.$tenant->paket.' Green Deahan Sport',
            'callback_url' => $finishRedirectUrl,
            'menit_berlaku' => self::MENIT_BERLAKU,
            'pelanggan' => ['nama' => (string) $tenant->nama_bisnis, 'email' => $tenant->email_admin, 'telepon' => $tenant->whatsapp_admin],
        ]);
    }

    /**
     * Perpanjangan tahunan tenant. $kode adalah TenantTagihanPerpanjangan::kode
     * (satu per siklus tagihan), bukan Tenant::kode_pendaftaran yang sekali pakai.
     *
     * @return array{redirect_url: ?string}
     */
    public function createPerpanjanganTransaction(Tenant $tenant, string $kode, int $jumlah, string $finishRedirectUrl): array
    {
        return $this->buatHalamanBayar([
            'invoice' => $kode,
            'jumlah' => $jumlah,
            'deskripsi' => 'Perpanjangan paket '.$tenant->paket.' Green Deahan Sport',
            'callback_url' => $finishRedirectUrl,
            'menit_berlaku' => self::MENIT_BERLAKU_PERPANJANGAN,
            'pelanggan' => ['nama' => (string) $tenant->nama_bisnis, 'email' => $tenant->email_admin, 'telepon' => $tenant->whatsapp_admin],
        ]);
    }

    /**
     * Pesanan toko. Berlaku sesuai config('toko.jam_kedaluwarsa').
     *
     * @return array{redirect_url: ?string, token_id: string}
     */
    public function createTokoTransaction(Order $order): array
    {
        $order->loadMissing('items');

        return $this->buatHalamanBayar([
            'invoice' => $order->code,
            'jumlah' => (int) $order->total,
            'deskripsi' => "Pesanan {$order->code}: ".$order->items->map(fn ($item) => "{$item->qty}x {$item->namaLengkap()}")->implode(', ').', ongkir',
            // Domain yang sedang dipakai pelanggan (greendeahan.com, www, atau lokal).
            'callback_url' => url($order->pathStatus()),
            'menit_berlaku' => (int) config('toko.jam_kedaluwarsa') * 60,
            'pelanggan' => ['nama' => (string) $order->customer_name, 'email' => $order->email, 'telepon' => $order->phone],
        ]);
    }

    /**
     * Panggilan sesungguhnya ke DOKU, sengaja dipisah supaya bisa
     * di-partial-mock di test tanpa panggilan jaringan ke sandbox DOKU.
     *
     * @param  array{invoice: string, jumlah: int, deskripsi: string, callback_url: string, menit_berlaku: int, pelanggan: array{nama: string, email: ?string, telepon: ?string}}  $params
     * @return array{redirect_url: ?string, token_id: string}
     */
    protected function buatHalamanBayar(array $params): array
    {
        $hasil = app(DokuService::class)->buatPembayaran(
            $params['invoice'],
            $params['jumlah'],
            $params['deskripsi'],
            $params['callback_url'],
            $params['menit_berlaku'],
            $params['pelanggan'],
        );

        return ['redirect_url' => $hasil['url'], 'token_id' => $hasil['token_id']];
    }
}
