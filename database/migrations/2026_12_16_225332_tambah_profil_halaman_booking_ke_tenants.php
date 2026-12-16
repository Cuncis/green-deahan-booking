<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Isi profil halaman booking publik tenant: deskripsi, kontak publik,
 * media sosial, fasilitas, serta teks syarat dan kebijakan pembatalan.
 * Semua boleh kosong; bagian halaman yang datanya kosong disembunyikan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('email_admin');
            $table->string('email_publik')->nullable()->after('deskripsi');
            $table->json('sosial_media')->nullable()->after('email_publik');
            $table->json('fasilitas')->nullable()->after('sosial_media');
            $table->text('syarat_ketentuan')->nullable()->after('fasilitas');
            $table->text('kebijakan_pembatalan')->nullable()->after('syarat_ketentuan');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'email_publik', 'sosial_media', 'fasilitas', 'syarat_ketentuan', 'kebijakan_pembatalan']);
        });
    }
};
