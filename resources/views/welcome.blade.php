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
        <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <a href="/" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span class="text-xl font-extrabold text-brand-teal">{{ config('app.name', 'HomeEase') }}</span>
                    </a>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('properties.index') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                            {{ __('Find a home') }}
                        </a>

                        @if (auth()->check())
                            <a href="{{ route(App\Support\Roles::dashboardRoute(auth()->user()->role) ?? 'login') }}" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
                                {{ __('Go to dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                                {{ __('Log in') }}
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
                                {{ __('Sign up') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <main class="bg-gray-50">
            <!-- Hero + search -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-16 sm:pt-24">
                <div class="text-center">
                    <span class="inline-flex items-center rounded-full bg-teal-50 px-3 py-1 font-semibold text-xs text-brand-teal uppercase tracking-wider">
                        {{ __('Malaysia') }}
                    </span>
                    <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-brand-navy">
                        {{ __('Find a place you can call home') }}
                    </h1>
                    <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ __('Verified rooms, houses and apartments across Malaysia, priced in RM per month. Built for students, families and landlords.') }}
                    </p>
                </div>

                <div class="mt-10 max-w-5xl mx-auto bg-white rounded-2xl shadow-md border border-gray-100 p-6 sm:p-8">
                    @include('properties.partials.search-form', ['idPrefix' => 'home'])
                </div>
            </div>

            <!-- Newest listings -->
            @if ($properties->isNotEmpty())
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
                    <div class="flex items-end justify-between">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                                {{ __('Newest verified homes') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Fresh listings, checked by the HomeEase team.') }}
                            </p>
                        </div>
                        <a href="{{ route('properties.index') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-full font-semibold text-brand-teal bg-white border border-brand-teal/30 hover:bg-teal-50 transition">
                            {{ __('Browse all homes') }}
                        </a>
                    </div>

                    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($properties as $property)
                            @include('properties.partials.card', ['property' => $property])
                        @endforeach
                    </div>

                    <div class="mt-10 text-center sm:hidden">
                        <a href="{{ route('properties.index') }}" class="inline-flex items-center min-h-[44px] px-6 py-3 rounded-full font-semibold text-brand-teal bg-white border border-brand-teal/30 hover:bg-teal-50 transition">
                            {{ __('Browse all homes') }}
                        </a>
                    </div>
                </div>
            @endif
        </main>

        <footer class="bg-white border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-sm text-gray-500">
                {{ config('app.name', 'HomeEase') }} — {{ __('Verified homes across Malaysia') }}
            </div>
        </footer>
    </body>
</html>
