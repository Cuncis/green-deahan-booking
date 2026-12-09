<?php

/*
|--------------------------------------------------------------------------
| DOKU Checkout (payment gateway)
|--------------------------------------------------------------------------
|
| Satu akun DOKU dipakai untuk booking lapangan, langganan tenant, dan toko
| online. Kredensial (Client ID dan Secret Key) diambil dari DOKU Back
| Office. Ganti sandbox ke produksi HANYA lewat .env atau menu superadmin
| "Pembayaran DOKU":
|
|   DOKU_ENV=production
|   DOKU_CLIENT_ID=<client id produksi>
|   DOKU_SECRET_KEY=<secret key produksi>
|
| Dokumentasi: https://developers.doku.com/accept-payments/doku-checkout
|
*/

$env = env('DOKU_ENV', 'sandbox') === 'production' ? 'production' : 'sandbox';

return [

    'env' => $env,

    'client_id' => env('DOKU_CLIENT_ID'),

    'secret_key' => env('DOKU_SECRET_KEY'),

    'base_url' => rtrim((string) env('DOKU_BASE_URL', $env === 'production' ? 'https://api.doku.com' : 'https://api-sandbox.doku.com'), '/'),

    'timeout' => (int) env('DOKU_TIMEOUT', 15),

    /*
     * Salinan nilai .env di atas. Menu superadmin "Pembayaran DOKU"
     * (App\Services\PengaturanDoku) boleh menimpa env/client_id/secret_key/
     * base_url saat runtime; salinan ini tetap jadi cadangan dan isian awal
     * form. env() tidak bisa dipanggil di luar file config saat config di-cache.
     */
    'dari_env' => [
        'env' => $env,
        'client_id' => env('DOKU_CLIENT_ID'),
        'secret_key' => env('DOKU_SECRET_KEY'),
        'base_url' => env('DOKU_BASE_URL'),
    ],

];
