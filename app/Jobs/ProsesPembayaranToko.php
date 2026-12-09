<?php

namespace App\Jobs;

use App\Enums\OrderStatus;
use App\Exceptions\DokuException;
use App\Mail\PesananTokoDibayar;
use App\Mail\PesananTokoDiterima;
use App\Models\Order;
use App\Models\PaymentWebhookLog;
use App\Services\DokuService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Konfirmasi pembayaran pesanan toko setelah notifikasi DOKU masuk.
 *
 * Isi notifikasi tidak dipercaya: status dan nominal diambil langsung dari
 * Check Status API DOKU (DokuService::cekStatus()) memakai kode pesanan
 * sebagai invoice. Pesanan hanya ditandai dibayar kalau DOKU bilang
 * SUCCESS dan nominalnya sama persis dengan total pesanan. Status PENDING
 * (DOKU belum selesai mencatat) dicoba lagi lewat antrean.
 *
 * Idempotent: baris pesanan dikunci dan statusnya dicek ulang, jadi webhook
 * yang sama datang dua kali (atau job jalan dua kali) hanya diproses sekali.
 */
class ProsesPembayaranToko implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /**
     * @var array<int, int>
     */
    public array $backoff = [10, 30, 60, 300];

    public function __construct(public int $logId, public int $orderId) {}

    public function handle(DokuService $doku): void
    {
        $log = PaymentWebhookLog::findOrFail($this->logId);
        $order = Order::findOrFail($this->orderId);

        if (! in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Expired], true)) {
            $this->catat($log, 'duplikat', "Pesanan sudah berstatus {$order->status->value}, tidak diproses lagi.");

            return;
        }

        if (! $order->payment_link) {
            $this->catat($log, 'ditolak', 'Pesanan tidak punya pembayaran DOKU.');

            return;
        }

        try {
            ['status' => $status, 'jumlah' => $nominal] = $doku->cekStatus($order->code);
        } catch (DokuException $galat) {
            $this->catat($log, 'gagal_cek', $galat->getMessage());

            throw $galat; // dicoba ulang oleh queue ($tries, $backoff)
        }

        if ($status === 'PENDING' && $this->attempts() < $this->tries) {
            $this->catat($log, 'menunggu', 'DOKU masih melaporkan PENDING, dicek lagi sebentar lagi.');
            $this->release(60);

            return;
        }

        if ($status === 'PENDING') {
            $this->catat($log, 'ditolak', 'DOKU masih melaporkan PENDING setelah semua percobaan.');
            $this->peringatkan($order, 'DOKU masih melaporkan PENDING setelah semua percobaan');

            return;
        }

        if ($status !== 'SUCCESS') {
            $this->catat($log, 'ditolak', "DOKU melaporkan status '{$status}', bukan SUCCESS.");

            return;
        }

        if ($nominal !== $order->total) {
            $this->catat($log, 'ditolak', "Nominal DOKU {$nominal} tidak sama dengan total pesanan {$order->total}.");

            return;
        }

        $baruDibayar = DB::transaction(function () {
            $order = Order::whereKey($this->orderId)->lockForUpdate()->firstOrFail();

            if (! in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Expired], true)) {
                return false;
            }

            $order->update(['status' => OrderStatus::Paid, 'paid_at' => now()]);

            return true;
        });

        if (! $baruDibayar) {
            $this->catat($log, 'duplikat', 'Pesanan sudah diproses oleh webhook lain.');

            return;
        }

        $this->catat($log, 'diproses', 'Pesanan ditandai dibayar.');

        Mail::to(config('toko.email_admin'))->queue(new PesananTokoDibayar($order->fresh('items')));
        Mail::to($order->email)->queue(new PesananTokoDiterima($order->fresh('items')));
        $order->messages()->create([
            'channel' => 'email',
            'template' => 'diterima',
            'subject' => "Pembayaran diterima, pesanan {$order->code} segera kami proses",
            'body' => 'Email otomatis: konfirmasi pembayaran diterima, berisi rincian pesanan dan link status.',
        ]);
    }

    /**
     * Semua percobaan habis (DOKU tidak bisa dihubungi): pelanggan mungkin
     * sudah membayar, jadi superadmin diberi peringatan untuk cek manual.
     */
    public function failed(?\Throwable $galat): void
    {
        $order = Order::find($this->orderId);

        if ($order) {
            $this->peringatkan($order, 'Status pembayaran tidak bisa dicek ke DOKU: '.($galat?->getMessage() ?? 'tanpa pesan'));
        }
    }

    /**
     * Level error sampai ke superadmin lewat PeringatanErrorService (lonceng dan email).
     */
    private function peringatkan(Order $order, string $alasan): void
    {
        Log::error('Pembayaran pesanan toko belum terkonfirmasi, cek manual di DOKU Back Office', [
            'kode' => $order->code,
            'total' => $order->total,
            'alasan' => $alasan,
        ]);
    }

    private function catat(PaymentWebhookLog $log, string $hasil, string $pesan): void
    {
        $log->update(['result' => $hasil, 'message' => mb_substr($pesan, 0, 255), 'processed_at' => now()]);
    }
}
