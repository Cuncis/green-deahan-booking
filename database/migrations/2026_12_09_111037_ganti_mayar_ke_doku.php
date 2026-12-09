<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mayar diganti DOKU Checkout: nama tabel dan kolom yang menyebut Mayar
 * dibuat netral, metode pembayaran DOKU di luar QRIS/VA/e-wallet (kartu
 * kredit, gerai retail, paylater) dicatat sebagai "lainnya", dan pengaturan
 * Mayar yang tersimpan di pengaturan_situs dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('mayar_webhook_logs', 'payment_webhook_logs');

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('mayar_payment_id', 'payment_token');
            $table->renameColumn('mayar_payment_link', 'payment_link');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->enum('metode', ['qris', 'ewallet', 'va', 'lainnya'])->change();
        });

        DB::table('pengaturan_situs')->whereIn('kunci', [
            'mayar_mode',
            'mayar_sandbox_api_key',
            'mayar_production_api_key',
            'mayar_sandbox_base_url',
            'mayar_production_base_url',
            'mayar_webhook_token',
        ])->delete();
    }

    public function down(): void
    {
        DB::table('pembayaran')->where('metode', 'lainnya')->update(['metode' => 'va']);

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->enum('metode', ['qris', 'ewallet', 'va'])->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('payment_token', 'mayar_payment_id');
            $table->renameColumn('payment_link', 'mayar_payment_link');
        });

        Schema::rename('payment_webhook_logs', 'mayar_webhook_logs');
    }
};
