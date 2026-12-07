@php
    use App\Models\Property;
    use App\Models\RentalRequest;

    $tenantRequests = $user->rentalRequests();
    $requestsSent = (clone $tenantRequests)->count();
    $pendingRequests = (clone $tenantRequests)->where('status', RentalRequest::STATUSES[0])->count();
    $acceptedRequests = (clone $tenantRequests)->where('status', RentalRequest::STATUSES[1])->count();

    $latestHomes = Property::query()
        ->where('is_verified', true)
        ->where('status', Property::STATUSES[0])
        ->with(['landlord', 'images'])
        ->latest()
        ->take(3)
        ->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <x-page-heading :name="$user->name" role="Tenant"
                        :subtitle="__('Track your rental requests and discover your next home.')" />
    </x-slot>

    <!-- Search shortcut + stat cards -->
    <div class="grid gap-6 lg:grid-cols-5">
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 p-5 sm:p-6">
            <h2 class="text-lg font-bold text-brand-navy">{{ __('Search for a home') }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ __('Verified rooms, apartments and houses across Malaysia.') }}</p>

            <form method="GET" action="{{ route('properties.index') }}" class="mt-4 flex gap-2">
                <div class="relative flex-1">
                    <x-icon name="map-pin" class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                    <input type="text" name="location" autocomplete="off"
                           placeholder="{{ __('State, city or area (e.g. Selangor)') }}"
                           aria-label="{{ __('Location') }}"
                           class="block w-full h-11 rounded-xl border-gray-300 ps-11 focus:border-brand-teal focus:ring-brand-teal/50 placeholder:text-gray-400 shadow-sm" />
                </div>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl bg-brand-orange text-white text-sm font-bold shadow-lg shadow-brand-orange/25 hover:bg-brand-orange-dark transition shrink-0">
                    <x-icon name="search" class="w-4.5 h-4.5 w-[18px] h-[18px]" />
                    <span class="hidden sm:inline">{{ __('Search') }}</span>
                </button>
            </form>
        </div>

        <div class="lg:col-span-3 grid gap-4 sm:gap-6 sm:grid-cols-3">
            <x-stat-card icon="envelope" accent="navy" label="{{ __('Requests sent') }}" :value="$requestsSent" href="{{ route('tenant.requests.index') }}" hint="{{ __('My requests') }}" />
            <x-stat-card icon="clock" accent="orange" label="{{ __('Pending') }}" :value="$pendingRequests" href="{{ route('tenant.requests.index') }}" hint="{{ __('Awaiting reply') }}" />
            <x-stat-card icon="check-circle" accent="teal" label="{{ __('Accepted') }}" :value="$acceptedRequests" href="{{ route('tenant.requests.index') }}" hint="{{ __('Time to move') }}" />
        </div>
    </div>

    <!-- Latest verified homes -->
    <section class="mt-10">
        <div class="flex items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-brand-navy">{{ __('Latest verified homes') }}</h2>
                <p class="mt-0.5 text-sm text-gray-500">{{ __('Fresh listings, checked by the HomeEase team.') }}</p>
            </div>
            <a href="{{ route('properties.index') }}" class="text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                {{ __('Browse all') }} &rarr;
            </a>
        </div>

        @if ($latestHomes->isEmpty())
            <div class="mt-4">
                <x-empty-state icon="search" title="{{ __('No verified homes yet') }}"
                               message="{{ __('New verified homes will appear here soon.') }}">
                    <x-slot name="action">
                        <a href="{{ route('properties.index') }}"
                           class="inline-flex items-center gap-2 min-h-[44px] px-6 py-3 rounded-full bg-brand-orange text-white text-sm font-bold shadow-lg shadow-brand-orange/25 hover:bg-brand-orange-dark transition">
                            {{ __('Browse homes') }}
                        </a>
                    </x-slot>
                </x-empty-state>
            </div>
        @else
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($latestHomes as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
