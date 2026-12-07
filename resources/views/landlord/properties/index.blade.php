<x-app-layout>
    <x-slot name="header">
        <x-page-heading title="{{ __('My Listings') }}"
                        subtitle="{{ __('Manage your listings and track their verification status.') }}">
            <x-slot name="actions">
                <a href="{{ route('landlord.properties.create') }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-6 py-3 rounded-full bg-brand-orange text-white text-sm font-bold shadow-lg shadow-brand-orange/30 hover:bg-brand-orange-dark hover:-translate-y-0.5 transition">
                    <x-icon name="plus" class="w-4 h-4" />
                    {{ __('Add Listing') }}
                </a>
            </x-slot>
        </x-page-heading>
    </x-slot>

    <x-auth-session-status :status="session('status')" />

    @if ($properties->isEmpty())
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
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($properties as $property)
                <div class="flex flex-col bg-white rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="relative p-3 pb-0">
                        <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-gradient-to-br from-teal-100 via-teal-50 to-brand-navy/10">
                            <a href="{{ route('properties.show', $property) }}" class="block w-full h-full">
                                @if ($image = $property->firstImage())
                                    <img src="{{ $image->url() }}" alt="{{ $property->title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-brand-teal/40">
                                        <x-icon name="photo" class="w-12 h-12" />
                                    </div>
                                @endif
                            </a>

                            <div class="absolute top-2 left-2 flex flex-wrap gap-1.5">
                                @if ($property->is_verified)
                                    <x-status-badge status="verified" />
                                @elseif ($property->rejection_reason)
                                    <x-status-badge status="rejected" />
                                @else
                                    <x-status-badge status="pending" />
                                @endif
                            </div>

                            <span class="absolute top-2 right-2 inline-flex items-center rounded-full {{ $property->status === 'available' ? 'bg-white/90 text-brand-teal' : 'bg-brand-navy/85 text-white' }} px-3 py-1 font-semibold text-xs uppercase tracking-wider shadow-sm backdrop-blur">
                                {{ __(ucfirst($property->status)) }}
                            </span>

                            <span class="absolute bottom-2 left-2 rounded-xl bg-white/95 backdrop-blur px-3 py-1.5 shadow-md">
                                <span class="text-base font-extrabold text-brand-navy">{{ __('RM :amount', ['amount' => number_format((float) $property->price_per_month, 0)]) }}</span>
                                <span class="text-xs font-medium text-gray-500">/ {{ __('month') }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="font-bold text-brand-navy line-clamp-1">
                            <a href="{{ route('properties.show', $property) }}" class="hover:text-brand-teal transition">
                                {{ $property->title }}
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 inline-flex items-center gap-1.5">
                            <x-icon name="map-pin" class="w-4 h-4 text-brand-teal shrink-0" />
                            {{ ucfirst($property->type) }} · {{ $property->city }}, {{ $property->state }}
                        </p>
                        <p class="mt-1.5 text-sm text-gray-500 inline-flex items-center gap-3">
                            <span class="inline-flex items-center gap-1"><x-icon name="bed" class="w-4 h-4 text-brand-teal" /> {{ $property->bedrooms }} {{ __('bed') }}</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="building" class="w-4 h-4 text-brand-teal" /> {{ $property->bathrooms }} {{ __('bath') }}</span>
                        </p>

                        @if ($property->rejection_reason)
                            <p class="mt-2 text-sm text-brand-orange line-clamp-2">
                                {{ __('Rejected: :reason', ['reason' => $property->rejection_reason]) }}
                            </p>
                        @endif

                        <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap gap-2 mt-auto">
                            <a href="{{ route('landlord.properties.edit', $property) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                                <x-icon name="pencil" class="w-4 h-4" />
                                {{ __('Edit') }}
                            </a>
                            <a href="{{ route('properties.show', $property) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 text-gray-600 text-sm font-semibold hover:border-brand-teal/50 hover:text-brand-teal transition">
                                {{ __('View') }}
                            </a>

                            <form method="POST" action="{{ route('landlord.properties.destroy', $property) }}"
                                  onsubmit="return confirm('{{ __('Are you sure you want to delete this listing?') }}');"
                                  class="ms-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-rose-200 text-rose-600 text-sm font-semibold hover:bg-rose-50 transition">
                                    <x-icon name="x" class="w-4 h-4" />
                                    {{ __('Delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
