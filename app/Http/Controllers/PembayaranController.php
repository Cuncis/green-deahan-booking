<?php

namespace App\Http\Controllers;

use App\Jobs\KirimNotifikasiWhatsApp;
use App\Models\Booking;
use App\Models\JadwalSlot;
use App\Models\PaymentWebhookLog;
use App\Models\Pembayaran;
use App\Models\ReminderLog;
use App\Models\Tenant;
use App\Models\TenantInvitation;
use App\Models\TenantTagihanPerpanjangan;
use App\Services\DokuService;
use App\Services\SlotBookingService;
use App\Services\TenantActivationService;
use App\Services\WebhookTokoService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    public function __construct(
        private readonly TenantActivationService $tenantActivationService,
        private readonly WebhookTokoService $webhookToko,
    ) {}

    /**
     * Notifikasi HTTP dari DOKU. Tidak lewat middleware IdentifikasiTenant
     * karena yang memanggil adalah server DOKU, bukan browser customer, jadi
     * tenant_id diambil dari data yang tersimpan, bukan dari domain. Lihat
     * references/multi-tenant.md.
     *
     * Satu Notification URL dipakai bersama. Notifikasi dicocokkan lewat
     * order.invoice_number, yaitu kode milik kita yang dikirim saat membuat
     * pembayaran (lihat PaymentService): kode pesanan toko, kode tagihan
     * perpanjangan, kode pendaftaran tenant, atau kode booking.
     */
    public function webhook(Request $request, DokuService $doku): JsonResponse
    {
        if (! $doku->notifikasiSah($request)) {
            return $this->tolakWebhook($request);
        }

        $payload = $request->json()->all();
        $data = $this->parseNotifikasiDoku($payload);

        $log = PaymentWebhookLog::create([
            'event' => is_string($payload['transaction']['status'] ?? null) ? $payload['transaction']['status'] : null,
            'payment_id' => $data['kode'] ?? null,
            'payload' => $payload,
        ]);

        if (! $data) {
            $log->update(['result' => 'ditolak', 'message' => 'Isi notifikasi tidak dikenali.', 'processed_at' => now()]);

            return response()->json(['message' => 'Isi notifikasi tidak dikenali.'], 400);
        }

        $pesananToko = $this->webhookToko->cariPesanan($data['kode']);

        if ($pesananToko) {
            return $this->webhookToko->terima($log, $pesananToko, $data['status']);
        }

        if (TenantTagihanPerpanjangan::where('kode', $data['kode'])->exists()) {
            $log->update(['result' => 'perpanjangan_tenant', 'processed_at' => now()]);

            return $this->prosesWebhookPerpanjangan($data);
        }

        if (Tenant::where('kode_pendaftaran', $data['kode'])->exists()) {
            $log->update(['result' => 'langganan_tenant', 'processed_at' => now()]);

            return $this->prosesWebhookLangganan($data);
        }

        $log->update(['result' => 'booking', 'processed_at' => now()]);

        return $this->prosesWebhookBooking($data);
    }

    /**
     * Aturan kepemilikan slot: booking hanya memiliki slotnya selama masih
     * `menunggu`. Command booking:lepas-slot-kadaluarsa dan pembatalan admin
     * mengubah booking dan slot bersamaan, jadi begitu booking `dibatalkan`
     * slotnya bisa sudah dipegang atau dibooking customer lain. Webhook yang
     * telat (invoice DOKU berlaku 2 jam, hold slot hanya beberapa menit)
     * tidak boleh menimpa slot itu.
     *
     * Urutan lock: slot dulu, baru booking, sama dengan command pelepas slot,
     * supaya keduanya tidak saling deadlock.
     *
     * @param  array{kode: string, status: string, metode: string, jumlah: int, kode_transaksi_gateway: string, raw: array<string, mixed>}  $data
     */
    private function prosesWebhookBooking(array $data): JsonResponse
    {
        $slotId = Booking::withoutGlobalScopes()
            ->where('kode_booking', $data['kode'])
            ->firstOrFail()
            ->slot_id;

        return DB::transaction(function () use ($data, $slotId) {
            $slot = JadwalSlot::withoutGlobalScopes()
                ->where('id', $slotId)
                ->lockForUpdate()
                ->first();

            $booking = Booking::withoutGlobalScopes()
                ->where('kode_booking', $data['kode'])
                ->lockForUpdate()
                ->firstOrFail();

            // Notifikasi yang sama dikirim ulang DOKU: sudah dicatat dan diproses,
            // jangan buat baris pembayaran kedua dan jangan proses lagi.
            $sudahDiproses = Pembayaran::where('booking_id', $booking->id)
                ->where('kode_transaksi_gateway', $data['kode_transaksi_gateway'])
                ->where('status', $data['status'])
                ->exists();

            if ($sudahDiproses) {
                return response()->json(['message' => 'Webhook diterima.']);
            }

            // Nominal tidak cocok: jangan dicatat sebagai uang masuk (sukses),
            // supaya laporan yang menjumlahkan pembayaran sukses tidak ikut.
            $nominalBeda = $data['status'] === 'sukses' && $data['jumlah'] !== (int) $booking->total_bayar;

            Pembayaran::create([
                'tenant_id' => $booking->tenant_id,
                'booking_id' => $booking->id,
                'metode' => $data['metode'],
                'jumlah' => $data['jumlah'],
                'status' => $nominalBeda ? 'pending' : $data['status'],
                'kode_transaksi_gateway' => $data['kode_transaksi_gateway'],
                'raw_response_gateway' => $data['raw'],
                'waktu_bayar' => $data['status'] === 'sukses' && ! $nominalBeda ? now() : null,
            ]);

            if ($nominalBeda) {
                $this->catatNominalBeda('booking', $data['kode'], $data['jumlah'], (int) $booking->total_bayar);
            } elseif ($data['status'] === 'sukses') {
                $this->konfirmasiBooking($booking, $slot, $data['jumlah']);
            } elseif ($data['status'] === 'gagal') {
                $this->batalkanBooking($booking, $slot);
            }

            return response()->json(['message' => 'Webhook diterima.']);
        });
    }

    /**
     * Notifikasi yang dikirim ulang DOKU (booking sudah dikonfirmasi) tidak
     * melakukan apa-apa lagi. Pembayaran yang telat (booking sudah
     * dibatalkan) hanya dihormati kalau slotnya masih kosong; kalau tidak,
     * uangnya sudah diterima tapi slotnya tidak boleh disentuh, jadi dicatat
     * sebagai error supaya superadmin mendapat peringatan dan mengembalikan
     * dananya. Booking yang dibatalkan admin (bukan oleh waktu habis) tidak
     * pernah dihidupkan lagi.
     */
    private function konfirmasiBooking(Booking $booking, ?JadwalSlot $slot, int $jumlahDibayar): void
    {
        if (in_array($booking->status_booking, ['dikonfirmasi', 'selesai'], true)) {
            return;
        }

        if ($booking->status_booking === 'dibatalkan') {
            if ($booking->alasan_pembatalan !== Booking::ALASAN_WAKTU_HABIS || ! $this->slotBisaDipakaiLagi($booking, $slot)) {
                Log::error('Pembayaran booking diterima setelah booking dibatalkan dan slot sudah tidak tersedia, perlu refund manual', [
                    'kode_booking' => $booking->kode_booking,
                    'tenant_id' => $booking->tenant_id,
                    'jumlah' => $jumlahDibayar,
                ]);

                return;
            }

            Log::warning('Pembayaran booking telat diterima, slot masih kosong jadi booking dikonfirmasi', [
                'kode_booking' => $booking->kode_booking,
                'tenant_id' => $booking->tenant_id,
            ]);
        }

        $booking->update(['status_booking' => 'dikonfirmasi', 'alasan_pembatalan' => null]);

        $slot?->update(['status' => 'booked', 'hold_sampai' => null, 'hold_token' => null]);

        $tenant = Tenant::find($booking->tenant_id);

        if ($slot && $tenant?->punyaFitur('reminder_otomatis')) {
            $waktuMain = Carbon::parse($slot->tanggal->format('Y-m-d').' '.$slot->jam_mulai);

            ReminderLog::create([
                'tenant_id' => $booking->tenant_id,
                'booking_id' => $booking->id,
                'waktu_kirim' => $waktuMain->subHours(2),
                'pesan' => "Reminder: jadwal main kamu di {$tenant->nama_bisnis} kurang dari 2 jam lagi.",
            ]);
        }

        KirimNotifikasiWhatsApp::dispatch($booking);
    }

    /**
     * Slot hanya boleh diambil lagi untuk pembayaran telat kalau benar-benar
     * kosong, belum lewat jam mulainya, dan tidak ada booking aktif lain yang
     * menunjuk ke slot yang sama.
     */
    private function slotBisaDipakaiLagi(Booking $booking, ?JadwalSlot $slot): bool
    {
        if (! $slot || SlotBookingService::sudahLewat($slot)) {
            return false;
        }

        // Sama dengan SlotBookingService::bisaDitahan(): hold yang kadaluarsa
        // dan belum jadi booking (token masih ada) dianggap kosong.
        $kosong = $slot->status === 'kosong'
            || ($slot->status === 'hold' && $slot->hold_token !== null && $slot->hold_sampai !== null && $slot->hold_sampai->isPast());

        if (! $kosong) {
            return false;
        }

        return ! Booking::withoutGlobalScopes()
            ->where('slot_id', $slot->id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status_booking', ['menunggu', 'dikonfirmasi'])
            ->exists();
    }

    /**
     * Hanya booking yang masih `menunggu` yang dibatalkan dan melepas slotnya.
     * EXPIRED dari DOKU bisa datang berjam-jam kemudian, saat slotnya sudah
     * dibooking customer lain.
     */
    private function batalkanBooking(Booking $booking, ?JadwalSlot $slot): void
    {
        if ($booking->status_booking !== 'menunggu') {
            return;
        }

        $booking->update(['status_booking' => 'dibatalkan']);

        $slot?->update(['status' => 'kosong', 'hold_sampai' => null, 'hold_token' => null]);
    }

    /**
     * Aktivasi tenant otomatis begitu invoice langganan dibayar (lihat
     * PaymentService::createLanggananTransaction()), pengganti aktivasi
     * manual lewat `php artisan tenant:activate`. dibayar_at dicek SETELAH
     * lockForUpdate() (bukan sebelumnya) supaya webhook yang dikirim ulang
     * oleh DOKU tidak memperpanjang tanggal_berakhir dua kali, lihat
     * references/anti-double-booking.md untuk pola lock-lalu-cek yang sama.
     *
     * @param  array{kode: string, status: string, metode: string, jumlah: int, kode_transaksi_gateway: string, raw: array<string, mixed>}  $data
     */
    private function prosesWebhookLangganan(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $tenant = Tenant::where('kode_pendaftaran', $data['kode'])
                ->lockForUpdate()
                ->firstOrFail();

            $harga = Tenant::hitungHargaLangganan((string) $tenant->paket, (bool) $tenant->custom_domain_diminta);

            if ($tenant->dibayar_at === null && $data['status'] === 'sukses' && $data['jumlah'] !== $harga) {
                $this->catatNominalBeda('langganan_tenant', $data['kode'], $data['jumlah'], $harga);
            } elseif ($tenant->dibayar_at === null && $data['status'] === 'sukses') {
                $tenant = $this->tenantActivationService->aktifkan($tenant);
                $tenant->update(['dibayar_at' => now()]);

                if ($tenant->email_admin) {
                    $invitation = TenantInvitation::buatUntuk($tenant, $tenant->email_admin);
                    $invitation->kirimEmail();
                }
            }

            return response()->json(['message' => 'Webhook diterima.']);
        });
    }

    /**
     * Aktivasi ulang (perpanjangan) tenant begitu invoice perpanjangan
     * dibayar, lihat PaymentService::createPerpanjanganTransaction() dan
     * command KirimTagihanPerpanjangan/NonaktifkanTenantKadaluarsa. Yang
     * dikunci di sini baris TenantTagihanPerpanjangan (bukan Tenant),
     * karena kode referensinya (satu per siklus tagihan) ada di baris itu,
     * bukan di tabel tenants. Cek status SETELAH lockForUpdate() supaya
     * notifikasi yang dikirim ulang oleh DOKU tidak memperpanjang
     * tanggal_berakhir dua kali, sama seperti prosesWebhookLangganan().
     *
     * @param  array{kode: string, status: string, metode: string, jumlah: int, kode_transaksi_gateway: string, raw: array<string, mixed>}  $data
     */
    private function prosesWebhookPerpanjangan(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $tagihan = TenantTagihanPerpanjangan::where('kode', $data['kode'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($tagihan->status === 'menunggu' && $data['status'] === 'sukses' && $data['jumlah'] !== (int) $tagihan->jumlah) {
                $this->catatNominalBeda('perpanjangan_tenant', $data['kode'], $data['jumlah'], (int) $tagihan->jumlah);
            } elseif ($tagihan->status === 'menunggu' && $data['status'] === 'sukses') {
                $tagihan->update(['status' => 'dibayar', 'dibayar_pada' => now()]);

                $this->tenantActivationService->aktifkan($tagihan->tenant);
            }

            return response()->json(['message' => 'Webhook diterima.']);
        });
    }

    /**
     * Terjemahkan notifikasi DOKU ke skema internal. Return null kalau
     * invoice, status, atau nominal tidak ada.
     *
     * Hanya SUCCESS yang dianggap lunas dan hanya EXPIRED yang membatalkan.
     * FAILED dan TIMEOUT menurut DOKU belum final (customer bisa mencoba
     * metode lain di halaman yang sama), jadi diperlakukan sebagai pending.
     * Bentuk body berbeda per channel; yang selalu ada: order.invoice_number,
     * order.amount, transaction.status, channel.id. Lihat
     * https://developers.doku.com/get-started-with-doku-api/notification
     *
     * @param  array<string, mixed>  $payload
     * @return array{kode: string, status: string, metode: string, jumlah: int, kode_transaksi_gateway: string, raw: array<string, mixed>}|null
     */
    private function parseNotifikasiDoku(array $payload): ?array
    {
        $kode = $payload['order']['invoice_number'] ?? null;
        $jumlah = $payload['order']['amount'] ?? null;
        $statusDoku = strtoupper((string) ($payload['transaction']['status'] ?? ''));

        if (! is_string($kode) || $kode === '' || ! is_numeric($jumlah) || $statusDoku === '') {
            return null;
        }

        $channel = strtoupper((string) ($payload['channel']['id'] ?? ''));
        $idTransaksi = $payload['transaction']['original_request_id'] ?? null;

        return [
            'kode' => $kode,
            'status' => match ($statusDoku) {
                'SUCCESS' => 'sukses',
                'EXPIRED' => 'gagal',
                default => 'pending',
            },
            'metode' => match (true) {
                $channel === 'QRIS' => 'qris',
                str_starts_with($channel, 'VIRTUAL_ACCOUNT') => 'va',
                str_starts_with($channel, 'EMONEY') => 'ewallet',
                default => 'lainnya',
            },
            'jumlah' => (int) round((float) $jumlah),
            'kode_transaksi_gateway' => is_string($idTransaksi) && $idTransaksi !== '' ? $idTransaksi : $kode,
            'raw' => $payload,
        ];
    }

    /**
     * Nominal yang dibayar tidak sama dengan tagihan: jangan diproses, catat
     * sebagai error supaya superadmin mendapat peringatan dan mengecek manual.
     */
    private function catatNominalBeda(string $tipe, string $kode, int $dibayar, int $tagihan): void
    {
        Log::error('Nominal pembayaran DOKU tidak sama dengan tagihan, tidak diproses', [
            'tipe' => $tipe,
            'kode' => $kode,
            'dibayar' => $dibayar,
            'tagihan' => $tagihan,
        ]);
    }

    private function tolakWebhook(Request $request): JsonResponse
    {
        Log::warning('Tanda tangan notifikasi DOKU tidak valid', ['ip' => $request->ip()]);

        return response()->json(['message' => 'Unauthorized'], 401);
    }
}
