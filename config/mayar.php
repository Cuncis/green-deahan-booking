<?php

/*
|--------------------------------------------------------------------------
| Mayar.id (payment gateway)
|--------------------------------------------------------------------------
|
| Satu akun Mayar dipakai untuk booking lapangan, langganan tenant, dan
| toko online. Ganti sandbox ke produksi HANYA lewat .env:
|
|   MAYAR_ENV=production
|   MAYAR_BASE_URL=https://api.mayar.id
|   MAYAR_API_KEY=<key produksi>
|
| Sandbox: buat API key di dashboard sandbox Mayar (https://web.mayar.io,
| menu Integration > API Key). Dokumentasi Mayar menyebut sandbox di
| api.mayar.io / web.mayar.io (alamat lama .club sudah tidak ada). Kalau
| key kamu dari alamat lain, isi MAYAR_BASE_URL sesuai asalnya.
|
*/

$env = env('MAYAR_ENV', env('MAYAR_IS_PRODUCTION', false) ? 'production' : 'sandbox');

return [

    'env' => $env,

    'api_key' => env('MAYAR_API_KEY'),

    'base_url' => rtrim((string) env('MAYAR_BASE_URL', $env === 'production' ? 'https://api.mayar.id' : 'https://api.mayar.io'), '/'),

    /*
     * Rahasia pilihan sendiri, dipasang sebagai ?token=... di URL webhook
     * yang didaftarkan di dashboard Mayar. Mayar tidak menandatangani
     * isi webhook, jadi ini lapisan pertama; lapisan kedua adalah cek
     * ulang status pembayaran langsung ke API Mayar.
     */
    'webhook_token' => env('MAYAR_WEBHOOK_TOKEN'),

    'timeout' => (int) env('MAYAR_TIMEOUT', 15),

    /*
     * Salinan nilai .env di atas. Menu superadmin "Pembayaran Mayar"
     * (App\Services\PengaturanMayar) boleh menimpa env/api_key/base_url/
     * webhook_token saat runtime; salinan ini tetap jadi cadangan dan isian
     * awal form. env() tidak bisa dipanggil di luar file config saat config di-cache.
     */
    'dari_env' => [
        'env' => $env,
        'api_key' => env('MAYAR_API_KEY'),
        'base_url' => env('MAYAR_BASE_URL'),
    ],

];
