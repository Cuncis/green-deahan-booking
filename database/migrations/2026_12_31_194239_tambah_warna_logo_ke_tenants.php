<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Warna kotak logo tenant, terpisah dari warna utama halaman booking.
 * Kosong berarti logo mengikuti warna_utama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('warna_logo')->nullable()->after('warna_utama');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('warna_logo');
        });
    }
};
