<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HomeEase') }}</title>

        <!-- Favicons / brand -->
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" href="/images/brand/favicon-32.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <meta property="og:image" content="{{ asset('images/brand/icon-512.png') }}">
        <meta name="theme-color" content="#14213D">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-brand-navy antialiased">
        <div class="min-h-screen bg-slate-50">
            @include('layouts.navigation')

            {{-- Page heading: gradient banner with the greeting / page title --}}
            @isset($header)
                <header class="relative overflow-hidden bg-gradient-to-br from-brand-teal via-brand-teal-dark to-brand-navy">
                    <div class="pointer-events-none absolute -top-24 -left-20 w-80 h-80 rounded-full bg-brand-teal-light/25 blur-3xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-28 -right-16 w-[26rem] h-[26rem] rounded-full bg-brand-orange/20 blur-3xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute top-6 right-1/3 w-48 h-48 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>

                    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
