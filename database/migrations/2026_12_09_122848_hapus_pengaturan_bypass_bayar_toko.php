<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Mode uji bayar toko (bypass DOKU) sudah dihapus dari kode; buang saklarnya.
     */
    public function up(): void
    {
        DB::table('pengaturan_situs')->where('kunci', 'toko_bypass_bayar')->delete();
    }

    public function down(): void
    {
        // Saklar sementara itu tidak dipulihkan.
    }
};
