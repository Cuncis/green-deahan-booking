<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tema warna halaman booking, salah satu kunci di config/tema_warna.php.
 * Kosong berarti tampilan bawaan (gelap) dengan aksen warna_utama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('tema_warna', 40)->nullable()->after('warna_logo');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('tema_warna');
        });
    }
};
