<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FORSIPOL KM PNP') }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}">
        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-forsipol-square.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-ink-50 text-ink-900 antialiased selection:bg-primary-600 selection:text-white">

        <!-- Navbar Utama -->
        <x-navbar />

        <div class="min-h-screen relative flex flex-col sm:justify-center items-center pt-28 sm:pt-32 pb-14 px-4 overflow-x-clip">
            <!-- Architectural Backdrop -->
            <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <div class="absolute inset-0 bg-gradient-to-b from-primary-50/50 via-ink-50 to-ink-50"></div>
                <div class="absolute inset-0 lattice-pattern opacity-80"></div>
            </div>

            <!-- Form Panel -->
            <div class="w-full {{ request()->routeIs('register') ? 'sm:max-w-xl' : 'sm:max-w-md' }} relative z-10 editorial-panel rounded-3xl px-6 py-8 sm:px-8 sm:py-9">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
