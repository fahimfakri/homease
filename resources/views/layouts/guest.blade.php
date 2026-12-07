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
        <div class="min-h-screen flex flex-col lg:flex-row bg-slate-50">
            {{-- Left: brand gradient panel (desktop only) --}}
            <aside class="hidden lg:flex lg:w-[44%] relative overflow-hidden bg-gradient-to-br from-brand-teal via-brand-teal-dark to-brand-navy flex-col justify-between p-12">
                <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-brand-teal-light/25 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-32 -right-16 w-[28rem] h-[28rem] rounded-full bg-brand-orange/20 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute top-16 right-1/4 w-56 h-56 rounded-full bg-white/10 blur-3xl" aria-hidden="true"></div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <svg class="w-11 h-11 text-brand-teal-light" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                    </svg>
                    <span class="text-2xl font-extrabold text-white">{{ config('app.name', 'HomeEase') }}</span>
                </a>

                <div class="relative">
                    <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-snug">
                        {{ __('Find a place you can call home') }}
                    </h1>
                    <p class="mt-3 text-white/75 max-w-md">
                        {{ __('Verified rooms, houses and apartments across Malaysia — trust first, no agent fees.') }}
                    </p>

                    <ul class="mt-8 space-y-4">
                        <li class="flex items-start gap-3 text-white/90">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 border border-white/20 shrink-0">
                                <x-icon name="shield-check" class="w-4.5 h-4.5 w-[18px] h-[18px]" />
                            </span>
                            <span class="text-sm font-medium">{{ __('Every landlord and listing is verified by our admin team.') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-white/90">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 border border-white/20 shrink-0">
                                <x-icon name="flag" class="w-4.5 h-4.5 w-[18px] h-[18px]" />
                            </span>
                            <span class="text-sm font-medium">{{ __('Report suspicious listings in one tap.') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-white/90">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 border border-white/20 shrink-0">
                                <x-icon name="chat" class="w-4.5 h-4.5 w-[18px] h-[18px]" />
                            </span>
                            <span class="text-sm font-medium">{{ __('Contact landlords directly over WhatsApp.') }}</span>
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-white/40">&copy; {{ date('Y') }} {{ config('app.name', 'HomeEase') }}</p>
            </aside>

            {{-- Right: the form in a white card --}}
            <div class="flex-1 flex flex-col items-center justify-center px-4 sm:px-6 py-10 sm:py-16">
                {{-- Small gradient header for mobile --}}
                <div class="w-full sm:max-w-md lg:hidden -mx-4 sm:mx-0 mb-8 bg-gradient-to-r from-brand-teal to-brand-navy rounded-b-none sm:rounded-2xl px-6 py-7 shadow-lg shadow-brand-navy/20">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <svg class="w-9 h-9 text-brand-teal-light" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span class="text-xl font-extrabold text-white">{{ config('app.name', 'HomeEase') }}</span>
                    </a>
                    <p class="mt-2 text-sm text-white/75">{{ __('Verified homes across Malaysia.') }}</p>
                </div>

                <div class="w-full sm:max-w-md bg-white shadow-xl shadow-gray-200/70 rounded-2xl border border-gray-100 px-6 py-8 sm:px-8 sm:py-9">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
