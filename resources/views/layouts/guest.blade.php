<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-tema="duralux">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#F0F2F8">

        <title>{{ config('app.name', 'Green Deahan Sport') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-favicon />
    </head>
    {{-- Duralux "minimal" auth page: one centered card with a round logo badge on its top edge. --}}
    <body class="bg-background font-sans text-ink antialiased">
        <main class="flex min-h-dvh flex-col">
            <div class="m-auto w-full max-w-[450px] px-4 py-14">
                <div class="relative rounded-card bg-card shadow-card">
                    <a href="/" class="absolute left-1/2 top-0 flex size-[72px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-card p-2.5 shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" aria-label="Green Deahan Sport, ke beranda">
                        <img src="{{ asset('favicon-192.png') }}" alt="" class="size-full object-contain" width="52" height="52">
                    </a>
                    <div class="px-6 pb-8 pt-16 sm:px-12 sm:pb-12">
                        {{ $slot }}
                    </div>
                </div>
                <p class="mt-6 text-center text-xs text-ink-soft">&copy; {{ date('Y') }} Green Deahan Sport</p>
            </div>
        </main>
    </body>
</html>
