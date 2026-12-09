<?php

namespace App\Http\Controllers;

use App\Jobs\KirimNotifikasiWhatsApp;
use App\Models\Booking;
use App\Models\JadwalSlot;
use App\Models\MayarWebhookLog;
use App\Models\Pembayaran;
use App\Models\ReminderLog;
use App\Models\Tenant;
use App\Models\TenantInvitation;
use App\Models\TenantTagihanPerpanjangan;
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
     * Endpoint webhook dari Mayar. Tidak lewat middleware IdentifikasiTenant
     * karena yang memanggil adalah server Mayar, bukan browser customer,
     * jadi tenant_id diambil dari data booking yang tersimpan, bukan dari
     * domain. Lihat references/multi-tenant.md.
     */
    public function webhook(Request $request): JsonResponse
    {
        if (! $this->verifyMayarToken($request)) {
            return $this->tolakWebhook($request);
        }

        // Semua webhook yang lolos token dicatat. Isinya dari body JSON saja,
        // token (query string) tidak ikut tersimpan.
        $payload = $request->json()->all();
        $log = MayarWebhookLog::create([
            'event' => is_string($payload['event'] ?? null) ? $payload['event'] : null,
            'payment_id' => is_string($payload['data']['id'] ?? null) ? $payload['data']['id'] : null,
            'payload' => $payload,
        ]);

        // Satu URL webhook Mayar dipakai bersama: pembayaran pesanan toko diteruskan ke WebhookTokoService.
        $pesananToko = $this->webhookToko->cariPesanan($payload);

        if ($pesananToko) {
            return $this->webhookToko->terima($log, $pesananToko);
        }

        $log->update(['result' => 'booking', 'processed_at' => now()]);

        $data = $this->parseMayarPayload($request);

        if (! $data) {
            return $this->tolakWebhook($request);
        }

        if ($data['tipe'] === 'langganan_tenant') {
            return $this->prosesWebhookLangganan($data);
        }

        if ($data['tipe'] === 'perpanjangan_tenant') {
            return $this->prosesWebhookPerpanjangan($data);
        }

        return $this->prosesWebhookBooking($data);
    }

    /**
     * Aturan kepemilikan slot: booking hanya memiliki slotnya selama masih
     * `menunggu`. Command booking:lepas-slot-kadaluarsa dan pembatalan admin
     * mengubah booking dan slot bersamaan, jadi begitu booking `dibatalkan`
     * slotnya bisa sudah dipegang atau dibooking customer lain. Webhook yang
     * telat (invoice Mayar berlaku 2 jam, hold slot hanya beberapa menit)
     * tidak boleh menimpa slot itu.
     *
     * Urutan lock: slot dulu, baru booking, sama dengan command pelepas slot,
     * supaya keduanya tidak saling deadlock.
     *
     * @param  array{tipe: string, kode: string, status: string, metode: ?string, jumlah: int, kode_transaksi_gateway: string, raw: array<string, mixed>}  $data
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

            // Webhook yang sama dikirim ulang Mayar: sudah dicatat dan diproses,
            // jangan buat baris pembayaran kedua dan jangan proses lagi.
            $sudahDiproses = Pembayaran::where('booking_id', $booking->id)
                ->where('kode_transaksi_gateway', $data['kode_transaksi_gateway'])
                ->where('status', $data['status'])
                ->exists();

            if ($sudahDiproses) {
                return response()->json(['message' => 'Webhook diterima.']);
            }

            Pembayaran::create([
                'tenant_id' => $booking->tenant_id,
                'booking_id' => $booking->id,
                'metode' => $data['metode'],
                'jumlah' => $data['jumlah'],
                'status' => $data['status'],
                'kode_transaksi_gateway' => $data['kode_transaksi_gateway'],
                'raw_response_gateway' => $data['raw'],
                'waktu_bayar' => $data['status'] === 'sukses' ? now() : null,
            ]);

            if ($data['status'] === 'sukses') {
                $this->konfirmasiBooking($booking, $slot, $data['jumlah']);
            } elseif ($data['status'] === 'gagal') {
                $this->batalkanBooking($booking, $slot);
            }

            return response()->json(['message' => 'Webhook diterima.']);
        });
    }

    /**
     * Webhook yang dikirim ulang Mayar (booking sudah dikonfirmasi) tidak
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
     * EXPIRED dari Mayar bisa datang berjam-jam kemudian, saat slotnya sudah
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
     * oleh Mayar tidak memperpanjang tanggal_berakhir dua kali, lihat
     * references/anti-double-booking.md untuk pola lock-lalu-cek yang sama.
     */
    private function prosesWebhookLangganan(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $tenant = Tenant::where('kode_pendaftaran', $data['kode'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($tenant->dibayar_at === null && $data['status'] === 'sukses') {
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
     * webhook yang dikirim ulang oleh Mayar tidak memperpanjang
     * tanggal_berakhir dua kali, sama seperti prosesWebhookLangganan().
     */
    private function prosesWebhookPerpanjangan(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $tagihan = TenantTagihanPerpanjangan::where('kode', $data['kode'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($tagihan->status === 'menunggu' && $data['status'] === 'sukses') {
                $tagihan->update(['status' => 'dibayar', 'dibayar_pada' => now()]);

                $this->tenantActivationService->aktifkan($tagihan->tenant);
            }

            return response()->json(['message' => 'Webhook diterima.']);
        });
    }

    /**
     * Terjemahkan notifikasi Mayar ke skema internal yang dipakai
     * konfirmasiBooking()/batalkanBooking() di atas. Return null kalau
     * status atau metode pembayaran belum pernah dipetakan (bukan berarti
     * invalid, tapi lebih aman ditolak daripada salah proses).
     *
     * Mayar TIDAK mendokumentasikan bentuk payload webhook secara lengkap
     * (lihat https://docs.mayar.id/integration/webhook), jadi status
     * dipetakan dari nilai yang dikonfirmasi dokumentasi invoice/detail
     * (unpaid/paid/expired, lihat https://docs.mayar.id/api-reference/invoice/detail)
     * ditambah variasi yang dipakai contoh notifikasi payment.received
     * (SUCCESS). Kalau di sandbox nanti ternyata field/nilai aslinya beda,
     * raw_response_gateway/tenant di baris terkait menyimpan payload
     * mentahnya untuk debugging, tinggal tambah pemetaannya di sini.
     *
     * extraData.tipe membedakan invoice booking (dibuat
     * PaymentService::buildParams()) dari invoice langganan tenant baru
     * (buildParamsLangganan()) dan invoice perpanjangan tenant
     * (buildParamsPerpanjangan()), default ke 'booking' untuk invoice lama
     * yang dibuat sebelum field ini ada. metode pembayaran cuma relevan
     * untuk booking (disimpan di Pembayaran::metode), jadi TIDAK digatekan
     * untuk tipe langganan_tenant/perpanjangan_tenant supaya webhook
     * pembayaran tenant tidak ditolak gara-gara Mayar kirim paymentMethod
     * yang belum ada di pemetaan booking (mis. transfer bank biasa/kartu
     * kredit yang tidak relevan buat booking tapi valid buat tenant).
     *
     * @return array{tipe: string, kode: string, status: string, metode: ?string, jumlah: int, kode_transaksi_gateway: string, raw: array<string, mixed>}|null
     */
    private function parseMayarPayload(Request $request): ?array
    {
        $tipe = (string) $request->input('data.extraData.tipe', 'booking');

        if (! in_array($tipe, ['booking', 'langganan_tenant', 'perpanjangan_tenant'], true)) {
            return null;
        }

        $status = match (strtoupper((string) $request->input('data.status'))) {
            'PAID', 'SUCCESS', 'SETTLED' => 'sukses',
            'EXPIRED', 'FAILED', 'CANCELLED', 'CANCELED' => 'gagal',
            'UNPAID', 'PENDING', 'CREATED' => 'pending',
            default => null,
        };

        $metode = match (strtoupper((string) $request->input('data.paymentMethod'))) {
            'QRIS' => 'qris',
            'VA', 'VIRTUAL_ACCOUNT', 'BANK_TRANSFER' => 'va',
            'EWALLET', 'GOPAY', 'OVO', 'DANA', 'SHOPEEPAY', 'LINKAJA' => 'ewallet',
            default => null,
        };

        $kode = (string) $request->input('data.extraData.noCustomer');
        $jumlah = $request->input('data.amount');

        if ($status === null || $kode === '' || $jumlah === null) {
            return null;
        }

        if ($tipe === 'booking' && $metode === null) {
            return null;
        }

        return [
            'tipe' => $tipe,
            'kode' => $kode,
            'status' => $status,
            'metode' => $metode,
            'jumlah' => (int) round((float) $jumlah),
            'kode_transaksi_gateway' => (string) $request->input('data.transactionId', $request->input('data.id')),
            'raw' => (array) $request->input('data'),
        ];
    }

    /**
     * Verifikasi webhook Mayar: shared secret dikirim sebagai query string
     * di URL webhook yang didaftarkan sendiri di dashboard Mayar
     * (.../api/webhook/pembayaran?token=MAYAR_WEBHOOK_TOKEN), bukan lewat
     * signature header seperti Midtrans/Xendit. Mayar tidak mendokumentasikan
     * mekanisme signing lain untuk webhook-nya.
     */
    private function verifyMayarToken(Request $request): bool
    {
        $expectedToken = config('mayar.webhook_token');
        $token = (string) $request->query('token');

        if (empty($expectedToken) || $token === '') {
            return false;
        }

        return hash_equals((string) $expectedToken, $token);
    }

    private function tolakWebhook(Request $request): JsonResponse
    {
        Log::warning('Webhook signature invalid', ['ip' => $request->ip()]);

        return response()->json(['message' => 'Unauthorized'], 401);
    }
}
