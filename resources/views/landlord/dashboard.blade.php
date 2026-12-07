@php
    use App\Models\RentalRequest;

    $properties = $user->properties()->with('images')->latest()->take(6)->get();
    $myListings = $user->properties()->count();
    $verifiedListings = $user->properties()->where('is_verified', true)->count();
    $awaitingVerification = $myListings - $verifiedListings;
    $pendingRequests = RentalRequest::whereHas('property', fn ($query) => $query->where('landlord_id', $user->id))
        ->where('status', RentalRequest::STATUSES[0])
        ->with(['property.images', 'tenant'])
        ->latest()
        ->take(5)
        ->get();
    $pendingRequestsCount = RentalRequest::whereHas('property', fn ($query) => $query->where('landlord_id', $user->id))
        ->where('status', RentalRequest::STATUSES[0])
        ->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <x-page-heading :name="$user->name" role="Landlord"
                        :subtitle="__('Manage your listings and respond to tenants looking for a home.')" >
            <x-slot name="actions">
                <a href="{{ route('landlord.properties.create') }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-6 py-3 rounded-full bg-brand-orange text-white text-sm font-bold shadow-lg shadow-brand-orange/30 hover:bg-brand-orange-dark hover:-translate-y-0.5 transition">
                    <x-icon name="plus" class="w-4 h-4" />
                    {{ __('Add new listing') }}
                </a>
            </x-slot>
        </x-page-heading>
    </x-slot>

    <!-- Stat cards -->
    <div class="grid gap-4 sm:gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card icon="building" accent="teal" label="{{ __('My listings') }}" :value="$myListings" href="{{ route('landlord.properties.index') }}" hint="{{ __('Manage listings') }}" />
        <x-stat-card icon="check-circle" accent="teal" label="{{ __('Verified') }}" :value="$verifiedListings" href="{{ route('landlord.properties.index') }}" hint="{{ __('Visible in search') }}" />
        <x-stat-card icon="clock" accent="orange" label="{{ __('Awaiting verification') }}" :value="$awaitingVerification" href="{{ route('landlord.properties.index') }}" hint="{{ __('Check status') }}" />
        <x-stat-card icon="inbox-arrow" accent="navy" label="{{ __('Pending requests') }}" :value="$pendingRequestsCount" href="{{ route('landlord.requests.index') }}" hint="{{ __('Review requests') }}" />
    </div>

    <!-- My listings -->
    <section class="mt-10">
        <div class="flex items-end justify-between gap-3">
            <h2 class="text-xl font-extrabold text-brand-navy">{{ __('My listings') }}</h2>
            <a href="{{ route('landlord.properties.index') }}" class="text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                {{ __('View all') }} &rarr;
            </a>
        </div>

        @if ($properties->isEmpty())
            <div class="mt-4">
                <x-empty-state icon="building" title="{{ __('No listings yet') }}"
                               message="{{ __('Create your first listing to start attracting tenants.') }}">
                    <x-slot name="action">
                        <a href="{{ route('landlord.properties.create') }}"
                           class="inline-flex items-center gap-2 min-h-[44px] px-6 py-3 rounded-full bg-brand-orange text-white text-sm font-bold shadow-lg shadow-brand-orange/25 hover:bg-brand-orange-dark transition">
                            <x-icon name="plus" class="w-4 h-4" />
                            {{ __('Add your first listing') }}
                        </a>
                    </x-slot>
                </x-empty-state>
            </div>
        @else
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($properties as $property)
                    <div class="flex flex-col bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300">
                        <div class="flex flex-col flex-1">
                            <div class="relative p-3 pb-0">
                                <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-gradient-to-br from-teal-100 via-teal-50 to-brand-navy/10">
                                    <a href="{{ route('landlord.properties.edit', $property) }}" class="block w-full h-full">
                                        @if ($image = $property->firstImage())
                                            <img src="{{ $image->url() }}" alt="{{ $property->title }}" class="w-full h-full object-cover" loading="lazy">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-brand-teal/40">
                                                <x-icon name="photo" class="w-12 h-12" />
                                            </div>
                                        @endif
                                    </a>
                                    <div class="absolute top-2 left-2">
                                        @if ($property->is_verified)
                                            <x-status-badge status="verified" />
                                        @elseif ($property->rejection_reason)
                                            <x-status-badge status="rejected" />
                                        @else
                                            <x-status-badge status="pending" />
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 flex flex-col flex-1">
                                <h3 class="font-bold text-brand-navy line-clamp-1">{{ $property->title }}</h3>
                                <p class="mt-1 text-sm text-gray-500 inline-flex items-center gap-1.5">
                                    <x-icon name="map-pin" class="w-4 h-4 text-brand-teal shrink-0" />
                                    {{ $property->city }}, {{ $property->state }}
                                </p>
                                <p class="mt-2 text-lg font-extrabold text-brand-teal">
                                    {{ __('RM :amount', ['amount' => number_format((float) $property->price_per_month, 0)]) }}
                                    <span class="text-xs font-medium text-gray-500">/ {{ __('month') }}</span>
                                </p>

                                <div class="mt-3 pt-3 border-t border-gray-100 flex flex-wrap gap-2 mt-auto">
                                    <a href="{{ route('landlord.properties.edit', $property) }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                        {{ __('Edit') }}
                                    </a>
                                    <a href="{{ route('properties.show', $property) }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 text-gray-600 text-sm font-semibold hover:border-brand-teal/50 hover:text-brand-teal transition">
                                        {{ __('View') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Recent rental requests -->
    <section class="mt-10">
        <div class="flex items-end justify-between gap-3">
            <h2 class="text-xl font-extrabold text-brand-navy">{{ __('Recent rental requests') }}</h2>
            <a href="{{ route('landlord.requests.index') }}" class="text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                {{ __('View all') }} &rarr;
            </a>
        </div>

        @if ($pendingRequests->isEmpty())
            <div class="mt-4">
                <x-empty-state icon="inbox" title="{{ __('No rental requests yet') }}"
                               message="{{ __('When tenants request to rent your listings, they will appear here.') }}" />
            </div>
        @else
            <div class="mt-4 bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
                <ul class="divide-y divide-gray-100">
                    @foreach ($pendingRequests as $request)
                        <li class="flex flex-col sm:flex-row sm:items-center gap-4 px-5 sm:px-6 py-4 hover:bg-slate-50/60 transition">
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-gradient-to-br from-teal-100 to-teal-50 shrink-0">
                                    @if ($image = $request->property->firstImage())
                                        <img src="{{ $image->url() }}" alt="{{ $request->property->title }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-brand-teal/50">
                                            <x-icon name="photo" class="w-5 h-5" />
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="font-semibold text-brand-navy">
                                        {{ $request->tenant->name }}
                                        <span class="font-normal text-gray-400">·</span>
                                        <span class="font-medium text-gray-600 truncate">{{ $request->property->title }}</span>
                                    </p>
                                    <p class="mt-0.5 text-sm text-gray-500">
                                        {{ $request->created_at->diffForHumans() }} · {{ __('Move-in') }} {{ $request->move_in_date->format('d M Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 shrink-0">
                                @include('rental-requests.partials.status-badge', ['status' => $request->status])
                                <a href="{{ route('landlord.requests.index') }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                                    {{ __('Respond') }}
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
</x-app-layout>
