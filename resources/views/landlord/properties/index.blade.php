<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-brand-navy leading-tight">
                {{ __('My Listings') }}
            </h2>
            <a href="{{ route('landlord.properties.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('Add Listing') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-auth-session-status :status="session('status')" />

            @if ($properties->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                    <div class="p-6 sm:p-8 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('No listings yet') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Create your first listing to start attracting tenants.') }}</p>
                        <a href="{{ route('landlord.properties.create') }}"
                           class="mt-6 inline-flex items-center px-5 py-2.5 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                            {{ __('Add Listing') }}
                        </a>
                    </div>
                </div>
            @else
                <div class="grid gap-6">
                    @foreach ($properties as $property)
                        <div class="group bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 hover:shadow-xl hover:border-brand-teal/40 transition duration-300">
                            <div class="flex flex-col sm:flex-row">
                                <!-- First photo -->
                                <div class="sm:w-56 h-44 sm:h-auto bg-gradient-to-br from-teal-100 via-teal-50 to-brand-navy/10 shrink-0 overflow-hidden">
                                    @if ($image = $property->firstImage())
                                        <img src="{{ $image->url() }}" alt="{{ $property->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-brand-teal/40">
                                            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 p-5 sm:p-6">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-lg font-bold text-brand-navy">{{ $property->title }}</h3>
                                        @if ($property->is_verified)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-teal-50 px-3 py-1 font-semibold text-xs text-brand-teal uppercase tracking-wider">
                                                <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                                {{ __('Verified') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-3 py-1 font-semibold text-xs text-brand-orange uppercase tracking-wider">
                                                <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                                {{ __('Pending verification') }}
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center rounded-full {{ $property->status === 'available' ? 'bg-teal-50 text-brand-teal' : 'bg-gray-100 text-gray-500' }} px-3 py-1 font-semibold text-xs uppercase tracking-wider">
                                            {{ __(ucfirst($property->status)) }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ ucfirst($property->type) }} · {{ $property->city }}, {{ $property->state }} ·
                                        {{ $property->bedrooms }} {{ __('bed') }} · {{ $property->bathrooms }} {{ __('bath') }}
                                    </p>

                                    <p class="mt-2 text-xl font-extrabold text-brand-teal">
                                        {{ __('RM :amount', ['amount' => number_format((float) $property->price_per_month, 0)]) }}
                                        <span class="text-sm font-medium text-gray-500">{{ __('/month') }}</span>
                                    </p>

                                    @if ($property->rejection_reason)
                                        <p class="mt-2 text-sm text-brand-orange">
                                            {{ __('Rejected: :reason', ['reason' => $property->rejection_reason]) }}
                                        </p>
                                    @endif

                                    <div class="mt-4 flex flex-wrap gap-3">
                                        <a href="{{ route('landlord.properties.edit', $property) }}"
                                           class="inline-flex items-center px-4 py-2 rounded-full border border-brand-teal text-brand-teal text-sm font-semibold hover:bg-teal-50 transition">
                                            {{ __('Edit') }}
                                        </a>

                                        <form method="POST" action="{{ route('landlord.properties.destroy', $property) }}"
                                              onsubmit="return confirm('{{ __('Are you sure you want to delete this listing?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-4 py-2 rounded-full border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
