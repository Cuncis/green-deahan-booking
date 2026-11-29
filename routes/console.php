<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Spatie\SuspiciousLogin\Models\LoginAttempt;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('booking:lepas-slot-kadaluarsa')->everyMinute();
Schedule::command('tenant:kirim-tagihan-perpanjangan')->daily();
Schedule::command('tenant:nonaktifkan-tenant-kadaluarsa')->daily();
Schedule::command('toko:kedaluwarsakan-pesanan')->hourly();
// Riwayat login (Keamanan Login) lebih dari prune_after_days (365 hari) dihapus.
Schedule::command('model:prune', ['--model' => [LoginAttempt::class]])->daily();
