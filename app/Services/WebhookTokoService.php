<?php

namespace App\Services;

use App\Jobs\ProsesPembayaranToko;
use App\Models\Order;
use App\Models\PaymentWebhookLog;
use Illuminate\Http\JsonResponse;

/**
 * Notifikasi DOKU untuk pesanan toko. Satu Notification URL dipakai
 * bersama, jadi notifikasi toko masuk lewat PembayaranController (URL yang
 * sama dengan booking) dan diteruskan ke sini kalau invoice-nya kode pesanan
 * toko.
 *
 * Isi notifikasi TIDAK dipercaya begitu saja walaupun tanda tangannya sah:
 * job ProsesPembayaranToko mengecek ulang status dan nominal langsung ke
 * Check Status API DOKU sebelum pesanan ditandai dibayar.
 */
class WebhookTokoService
{
    /**
     * Invoice DOKU untuk pesanan toko adalah kode pesanan itu sendiri.
     */
    public function cariPesanan(string $invoice): ?Order
    {
        return Order::where('code', $invoice)->first();
    }

    /**
     * Balas DOKU secepatnya; pengecekan ke DOKU dan update pesanan berjalan
     * di queue. DOKU menyarankan cek status minimal 60 detik setelah bayar.
     */
    public function terima(PaymentWebhookLog $log, Order $order, string $status): JsonResponse
    {
        $log->update(['order_id' => $order->id]);

        if ($status !== 'sukses') {
            $log->update(['result' => 'diabaikan', 'message' => 'Status selain SUCCESS tidak diproses.', 'processed_at' => now()]);

            return response()->json(['message' => 'Notifikasi diabaikan.']);
        }

        ProsesPembayaranToko::dispatch($log->id, $order->id)->delay(now()->addMinute());

        return response()->json(['message' => 'Notifikasi diterima.']);
    }
}
