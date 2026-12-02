<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HomeEase') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-brand-navy antialiased">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:justify-center sm:pt-0 bg-gray-50">
            <a href="/" class="flex items-center gap-2 mb-6">
                <svg class="w-10 h-10 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                </svg>
                <span class="text-2xl font-extrabold text-brand-teal">{{ config('app.name', 'HomeEase') }}</span>
            </a>

            <div class="w-full sm:max-w-md mt-2 px-6 py-6 bg-white shadow-lg rounded-2xl sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
