<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'HomeEase') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans text-brand-navy antialiased">
        <nav class="bg-white/80 backdrop-blur-md border-b border-white/40 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <a href="/" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span class="text-xl font-extrabold text-brand-teal">{{ config('app.name', 'HomeEase') }}</span>
                    </a>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('properties.index') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-teal hover:text-brand-teal-dark hover:bg-teal-50 transition">
                            {{ __('Find a home') }}
                        </a>

                        @if (auth()->check())
                            <a href="{{ route(App\Support\Roles::dashboardRoute(auth()->user()->role) ?? 'login') }}" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark shadow-lg shadow-brand-orange/25 transition">
                                {{ __('Go to dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-teal hover:text-brand-teal-dark hover:bg-teal-50 transition">
                                {{ __('Log in') }}
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark shadow-lg shadow-brand-orange/25 transition">
                                {{ __('Sign up') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <main class="bg-gray-50">
            <!-- Hero -->
            <section class="relative overflow-hidden bg-gradient-to-br from-brand-teal via-brand-teal-dark to-brand-navy">
                <!-- Soft blurred colour blobs -->
                <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-brand-teal-light/30 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-32 -right-16 w-[28rem] h-[28rem] rounded-full bg-brand-orange/20 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute top-10 right-1/4 w-64 h-64 rounded-full bg-white/10 blur-3xl" aria-hidden="true"></div>

                <!-- Malaysian rooftops illustration -->
                <svg class="pointer-events-none absolute bottom-0 inset-x-0 w-full h-48 sm:h-64 text-white/10" viewBox="0 0 1440 320" preserveAspectRatio="xMidYMax slice" fill="currentColor" aria-hidden="true">
                    <!-- twin towers (KL) -->
                    <path d="M120 320V96l24-16 24 16v224h-48Zm-12 0h72" />
                    <path d="M216 320V120l20-14 20 14v200h-40Z" />
                    <!-- kampung-style pitched rooftops -->
                    <path d="M280 320V200l50-44 50 44v120Z" />
                    <path d="M420 320V180l60-52 60 52v140Z" />
                    <path d="M580 320V210l44-38 44 38v110Z" />
                    <!-- long shop-house row -->
                    <path d="M700 320V190l28-24 28 24v130Zm56 0V190l28-24 28 24v130Zm56 0V190l28-24 28 24v130Z" />
                    <!-- Merdeka 118-style spire -->
                    <path d="M960 320V70l18-40 18 40v250Z" />
                    <path d="M1020 320V150l36-30 36 30v170Z" />
                    <!-- more rooftops -->
                    <path d="M1120 320V200l50-44 50 44v120Z" />
                    <path d="M1260 320V180l60-52 60 52v140Z" />
                    <path d="M1360 320V210l44-38 44 38v110Z" />
                    <!-- ground line -->
                    <rect x="0" y="304" width="1440" height="16" />
                </svg>

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 sm:pt-24 sm:pb-32 text-center">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur border border-white/20 px-4 py-1.5 font-semibold text-xs text-white uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ __('Verified homes across Malaysia') }}
                    </span>
                    <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight drop-shadow-sm">
                        {{ __('Find a place you can call home') }}
                    </h1>
                    <p class="mt-4 text-lg sm:text-xl text-white/80 max-w-2xl mx-auto">
                        {{ __('Verified rooms, houses and apartments across Malaysia, priced in RM per month. Built for students, families and landlords.') }}
                    </p>

                    <!-- Floating search card -->
                    <div class="mt-10 max-w-5xl mx-auto bg-white rounded-2xl shadow-xl shadow-brand-navy/30 p-6 sm:p-8 text-left">
                        @include('properties.partials.search-form', ['idPrefix' => 'home', 'horizontal' => true])
                    </div>
                </div>
            </section>

            <!-- Stats strip -->
            <section class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="-mt-12 grid gap-4 sm:grid-cols-3 bg-white rounded-2xl shadow-xl shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 reveal-up">
                    <div class="text-center sm:border-r sm:border-gray-100">
                        <p class="text-3xl sm:text-4xl font-extrabold text-brand-teal">{{ number_format((int) ($stats['verifiedListings'] ?? 0)) }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-500 uppercase tracking-wider">{{ __('Verified listings') }}</p>
                    </div>
                    <div class="text-center sm:border-r sm:border-gray-100">
                        <p class="text-3xl sm:text-4xl font-extrabold text-brand-teal">{{ number_format((int) ($stats['landlords'] ?? 0)) }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-500 uppercase tracking-wider">{{ __('Landlords') }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl sm:text-4xl font-extrabold text-brand-teal">{{ number_format((int) ($stats['locations'] ?? 0)) }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-500 uppercase tracking-wider">{{ __('Cities covered') }}</p>
                    </div>
                </div>
            </section>

            <!-- Browse by type -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
                <div class="reveal-up">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">{{ __('Browse by type') }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Start with the kind of home you\'re looking for.') }}</p>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    <a href="{{ route('properties.index', ['type' => 'room']) }}"
                       class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-teal to-brand-teal-dark p-6 sm:p-8 shadow-lg shadow-brand-teal/25 hover:shadow-xl hover:-translate-y-1 transition duration-300 reveal-up">
                        <svg class="w-10 h-10 text-white/90" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                        </svg>
                        <h3 class="mt-4 text-xl font-extrabold text-white">{{ __('Rooms') }}</h3>
                        <p class="mt-1 text-sm text-white/75">{{ __('Budget-friendly, often with gender preference options.') }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-white group-hover:gap-2 transition-all">
                            {{ __('Browse rooms') }} &rarr;
                        </span>
                    </a>

                    <a href="{{ route('properties.index', ['type' => 'house']) }}"
                       class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-navy to-[#1f3260] p-6 sm:p-8 shadow-lg shadow-brand-navy/25 hover:shadow-xl hover:-translate-y-1 transition duration-300 reveal-up">
                        <svg class="w-10 h-10 text-white/90" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <h3 class="mt-4 text-xl font-extrabold text-white">{{ __('Houses') }}</h3>
                        <p class="mt-1 text-sm text-white/75">{{ __('Terrace and landed homes for families and groups.') }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-white group-hover:gap-2 transition-all">
                            {{ __('Browse houses') }} &rarr;
                        </span>
                    </a>

                    <a href="{{ route('properties.index', ['type' => 'apartment']) }}"
                       class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-orange to-[#f97316] p-6 sm:p-8 shadow-lg shadow-brand-orange/25 hover:shadow-xl hover:-translate-y-1 transition duration-300 reveal-up">
                        <svg class="w-10 h-10 text-white/90" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" transform="translate(0, 0)" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Zm9-13.5h.008v.008h-.008V7.5Zm0 3.75h.008v.008h-.008v-.008Zm0 3.75h.008v.008h-.008v-.008ZM14.25 7.5h.008v.008h-.008V7.5Zm0 3.75h.008v.008h-.008v-.008Zm0 3.75h.008v.008h-.008v-.008Z" />
                        </svg>
                        <h3 class="mt-4 text-xl font-extrabold text-white">{{ __('Apartments') }}</h3>
                        <p class="mt-1 text-sm text-white/75">{{ __('Condos and flats near campuses and the city centre.') }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-white group-hover:gap-2 transition-all">
                            {{ __('Browse apartments') }} &rarr;
                        </span>
                    </a>
                </div>
            </section>

            <!-- Latest verified homes -->
            @if ($properties->isNotEmpty())
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
                    <div class="flex items-end justify-between reveal-up">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                                {{ __('Latest verified homes') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Fresh listings, checked by the HomeEase team.') }}
                            </p>
                        </div>
                        <a href="{{ route('properties.index') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-xl font-semibold text-brand-teal bg-white border border-brand-teal/30 hover:bg-teal-50 transition">
                            {{ __('View all') }} &rarr;
                        </a>
                    </div>

                    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($properties as $property)
                            <x-property-card :property="$property" class="reveal-up" />
                        @endforeach
                    </div>

                    <div class="mt-10 text-center sm:hidden">
                        <a href="{{ route('properties.index') }}" class="inline-flex items-center min-h-[44px] px-6 py-3 rounded-xl font-semibold text-brand-teal bg-white border border-brand-teal/30 hover:bg-teal-50 transition">
                            {{ __('View all homes') }}
                        </a>
                    </div>
                </section>
            @endif

            <!-- How it works -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
                <div class="text-center reveal-up">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">{{ __('How it works') }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ __('From searching to moving in, in three simple steps.') }}</p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <div class="relative bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 text-center reveal-up">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-teal to-brand-teal-dark text-white text-xl font-extrabold shadow-lg shadow-brand-teal/25">1</span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Search verified homes') }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __('Every listing is checked by our admin team before it goes live.') }}</p>
                    </div>
                    <div class="relative bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 text-center reveal-up">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-navy to-[#1f3260] text-white text-xl font-extrabold shadow-lg shadow-brand-navy/25">2</span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Chat on WhatsApp') }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __('Ask questions directly — phone numbers stay private until you\'re ready.') }}</p>
                    </div>
                    <div class="relative bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 text-center reveal-up">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-orange to-[#f97316] text-white text-xl font-extrabold shadow-lg shadow-brand-orange/25">3</span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Send a rental request') }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __('Request a move-in date and the landlord replies with next steps.') }}</p>
                    </div>
                </div>
            </section>

            <!-- Why HomeEase -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
                <div class="text-center reveal-up">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">{{ __('Why HomeEase') }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Trust first — so you can focus on the home, not the risk.') }}</p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <div class="bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 reveal-up">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Admin-verified landlords') }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __('Phone, photos and ownership are checked by a human before any listing is approved.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 reveal-up">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-orange-50 text-brand-orange">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M.75 3h9L4.5 7.25c1.5 1 2.25 2.5 2.25 4.25a5.25 5.25 0 1 1-9.5 3.05" transform="translate(7.75, 4.25) scale(1)"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Report suspicious listings') }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __('See something off? One tap flags it to our admins, who can re-check or take it down.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-6 sm:p-8 reveal-up">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Built for students') }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __('Monthly RM pricing, gender preference filters and campuses across Malaysia in mind.') }}</p>
                    </div>
                </div>
            </section>

            <!-- Landlord CTA -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 pb-20">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-orange to-[#f97316] shadow-xl shadow-brand-orange/30 p-8 sm:p-12 text-center reveal-up">
                    <div class="pointer-events-none absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-12 w-64 h-64 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>

                    <h2 class="relative text-2xl sm:text-3xl font-extrabold text-white">{{ __('Have a room to rent?') }}</h2>
                    <p class="relative mt-2 text-white/85 max-w-xl mx-auto">
                        {{ __('List it free, get verified once, and reach trusted tenants near your property — no agent fees.') }}
                    </p>
                    <a href="{{ route('register') }}"
                       class="relative mt-6 inline-flex items-center gap-2 min-h-[44px] px-8 py-3 rounded-xl bg-white text-brand-orange text-sm font-bold hover:bg-teal-50 shadow-lg transition">
                        {{ __('List it free') }}
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </section>
        </main>

        <footer class="bg-brand-navy">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid gap-10 md:grid-cols-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <svg class="w-8 h-8 text-brand-teal-light" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            <span class="text-xl font-extrabold text-white">{{ config('app.name', 'HomeEase') }}</span>
                        </div>
                        <p class="mt-3 text-sm text-white/60 max-w-xs">
                            {{ __('Verified rooms, houses and apartments across Malaysia — trust first, no agent fees.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-white/50">{{ __('Quick links') }}</p>
                        <div class="mt-4 grid grid-cols-2 gap-x-8 gap-y-2">
                            <a href="{{ route('properties.index') }}" class="text-sm text-white/75 hover:text-white transition">{{ __('Find a home') }}</a>
                            <a href="{{ route('properties.index', ['type' => 'room']) }}" class="text-sm text-white/75 hover:text-white transition">{{ __('Rooms') }}</a>
                            <a href="{{ route('properties.index', ['type' => 'house']) }}" class="text-sm text-white/75 hover:text-white transition">{{ __('Houses') }}</a>
                            <a href="{{ route('properties.index', ['type' => 'apartment']) }}" class="text-sm text-white/75 hover:text-white transition">{{ __('Apartments') }}</a>
                            <a href="{{ route('login') }}" class="text-sm text-white/75 hover:text-white transition">{{ __('Log in') }}</a>
                            <a href="{{ route('register') }}" class="text-sm text-white/75 hover:text-white transition">{{ __('Sign up') }}</a>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-white/50">{{ __('About') }}</p>
                        <p class="mt-4 text-sm text-white/60">
                            {{ __('Every landlord is verified by our admin team — phone, photos and ownership — before a listing goes live. Spot something off? Report it in one tap.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-white/50">&copy; {{ date('Y') }} {{ config('app.name', 'HomeEase') }} — {{ __('Verified homes across Malaysia') }}</p>
                    <p class="text-xs text-white/50">{{ __('Built with ILMUcode for the Jom Bina Hackathon') }}</p>
                </div>
            </div>
        </footer>
    </body>
</html>
