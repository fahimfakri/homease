@php
    $user = auth()->user();
    $isLandlord = $user->isLandlord();
    $isAdmin = $user->isAdmin();

    $myListings = $isLandlord ? $user->properties()->count() : null;
    $pendingVerification = $isLandlord ? $user->properties()->where('is_verified', false)->count() : null;
    $listingsToVerify = $isAdmin ? \App\Models\Property::where('is_verified', false)->count() : null;
    $openReports = $isAdmin ? \App\Models\ListingReport::where('status', 'open')->count() : null;

    $tenantRequests = $user->isTenant() ? $user->rentalRequests() : null;
    $pendingRequests = $tenantRequests ? (clone $tenantRequests)->where('status', \App\Models\RentalRequest::STATUSES[0])->count() : null;
    $acceptedRequests = $tenantRequests ? (clone $tenantRequests)->where('status', \App\Models\RentalRequest::STATUSES[1])->count() : null;
    $newRequests = $isLandlord
        ? \App\Models\RentalRequest::whereHas('property', fn ($query) => $query->where('landlord_id', $user->id))
            ->where('status', \App\Models\RentalRequest::STATUSES[0])
            ->count()
        : null;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ __(ucfirst($roleArea).' Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-teal text-white text-xl font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <div>
                            <h1 class="text-2xl font-bold text-brand-navy">{{ __('Welcome, :name', ['name' => $user->name]) }}</h1>
                            <p class="mt-1 text-sm">
                                <span class="inline-flex items-center rounded-full bg-teal-50 px-3 py-1 font-semibold text-xs text-brand-teal uppercase tracking-wider">
                                    {{ __(ucfirst($user->role)) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <p class="mt-6 text-gray-600">
                        {{ __('This is your :role area. More features are coming soon.', ['role' => ucfirst($roleArea)]) }}
                    </p>
                </div>
            </div>

            @if ($roleArea === 'tenant')
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <a href="{{ route('tenant.requests.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold {{ $pendingRequests > 0 ? 'text-brand-orange' : 'text-brand-navy' }}">{{ $pendingRequests }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('Pending requests') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('My requests') }} &rarr;</p>
                    </a>

                    <a href="{{ route('tenant.requests.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold {{ $acceptedRequests > 0 ? 'text-brand-teal' : 'text-brand-navy' }}">{{ $acceptedRequests }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('Accepted requests') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('My requests') }} &rarr;</p>
                    </a>
                </div>

                <div class="mt-6 bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                    <div class="p-6 sm:p-8 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Ready to find your next home?') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Search verified rooms, apartments and houses across Malaysia.') }}</p>
                        <a href="{{ route('properties.index') }}"
                           class="mt-6 inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-full bg-brand-orange text-white text-sm font-semibold hover:bg-brand-orange-dark transition">
                            {{ __('Browse homes') }}
                        </a>
                    </div>
                </div>
            @endif

            @if ($isLandlord)
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <a href="{{ route('landlord.requests.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold {{ $newRequests > 0 ? 'text-brand-orange' : 'text-brand-navy' }}">{{ $newRequests }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('New requests') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('Review rental requests') }} &rarr;</p>
                    </a>

                    <a href="{{ route('landlord.properties.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold text-brand-navy">{{ $myListings }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('My listings') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('Manage my listings') }} &rarr;</p>
                    </a>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <a href="{{ route('landlord.properties.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold text-brand-navy">{{ $myListings }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('My listings') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('Manage my listings') }} &rarr;</p>
                    </a>

                    <a href="{{ route('landlord.properties.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold {{ $pendingVerification > 0 ? 'text-brand-orange' : 'text-brand-navy' }}">{{ $pendingVerification }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('Pending verification') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('Check my verification status') }} &rarr;</p>
                    </a>
                </div>
            @endif

            @if ($isAdmin)
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <a href="{{ route('admin.verifications.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold {{ $listingsToVerify > 0 ? 'text-brand-orange' : 'text-brand-navy' }}">{{ $listingsToVerify }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('Listings to verify') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('Review pending listings') }} &rarr;</p>
                    </a>

                    <a href="{{ route('admin.reports.index') }}"
                       class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 hover:border-brand-teal transition">
                        <p class="text-3xl font-extrabold {{ $openReports > 0 ? 'text-brand-orange' : 'text-brand-navy' }}">{{ $openReports }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-600">{{ __('Open reports') }}</p>
                        <p class="mt-3 text-sm font-medium text-brand-teal">{{ __('Review tenant reports') }} &rarr;</p>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
