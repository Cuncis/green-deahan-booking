<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="format-detection" content="telephone=no">
        @php($latar = config('tema_warna')[$page['props']['bisnis']['tema'] ?? ''] ?? '#121212')
        <meta name="theme-color" content="{{ $latar }}">

        @php($meta = $page['props']['meta'] ?? [])
        <title inertia>{{ $meta['title'] ?? 'Booking Lapangan' }}</title>
        @if (! empty($meta['description']))
            <meta name="description" content="{{ $meta['description'] }}">
        @endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@500;600;700;800&display=swap" rel="stylesheet">

        {{-- Root view halaman booking customer React, lihat HandleInertiaRequests::rootView() --}}
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/booking/app.tsx'])
        @inertiaHead
        <x-favicon />
    </head>
    <body class="antialiased" style="background:{{ $latar }}">
        @inertia
    </body>
</html>
