<?php

/*
|--------------------------------------------------------------------------
| Chatbot AI di situs korporat dan toko (greendeahan.com)
|--------------------------------------------------------------------------
|
| Fakta dan aturan yang dipakai chatbot ada di config/chatbot_fakta.php.
|
*/

return [

    /*
     * false = tombol chat tidak tampil dan POST /chatbot membalas 404.
     * Nyalakan: CHATBOT_AKTIF=true.
     */
    'aktif' => (bool) env('CHATBOT_AKTIF', false),

    /*
     * API key Anthropic. Hanya dibaca lewat config() di server, tidak pernah
     * dikirim ke browser atau ditulis ke log.
     */
    'api_key' => env('ANTHROPIC_API_KEY'),

    /*
     * Haiku cukup untuk tanya jawab singkat dan paling murah. Untuk jawaban yang
     * lebih teliti, isi CHATBOT_MODEL dengan claude-sonnet-5-6 atau claude-opus-5-6.
     */
    'model' => env('CHATBOT_MODEL', 'claude-haiku-5-5'),

    /*
     * Seberapa dalam model berpikir (low, medium, high) dan batas token
     * jawaban, termasuk token berpikir.
     */
    'effort' => 'medium',
    'maks_token' => 2000,

    /*
     * Tiap jawaban yang sedang berjalan memakai satu proses PHP-FPM. Batasi
     * jumlahnya supaya halaman lain tetap terlayani, dan batasi waktunya (detik).
     */
    'maks_bersamaan' => (int) env('CHATBOT_MAKS_BERSAMAAN', 3),
    'batas_waktu' => 60,
    'batas_waktu_sambung' => 20,

    /*
     * Batas isi percakapan yang dikirim browser.
     */
    'maks_karakter' => 500,
    'maks_pertanyaan' => 15,
    'maks_karakter_riwayat' => 30000,

    /*
     * Batas pemakaian. Hitungan harian berganti pukul 00.00 WIB.
     */
    'per_menit' => 5,
    'per_hari_pengunjung' => 40,
    'per_hari_situs' => (int) env('CHATBOT_PER_HARI_SITUS', 200),

];
