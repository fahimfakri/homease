<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ __('Listings to Verify') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-auth-session-status :status="session('status')" />

            @if (session('error'))
                <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-600">
                    {{ session('error') }}
                </div>
            @endif

            @if ($properties->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                    <div class="p-6 sm:p-8 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('Nothing to verify') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('All listings have been reviewed.') }}</p>
                    </div>
                </div>
            @else
                <div class="grid gap-6">
                    @foreach ($properties as $property)
                        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                            <div class="flex flex-col lg:flex-row">
                                <!-- Photos -->
                                <div class="lg:w-72 bg-gray-100 shrink-0">
                                    @if ($property->images->isNotEmpty())
                                        <div class="grid grid-cols-3 lg:grid-cols-2 gap-1 p-1">
                                            @foreach ($property->images->take(6) as $image)
                                                <img src="{{ $image->url() }}" alt="{{ $property->title }}"
                                                     class="w-full h-24 lg:h-28 object-cover rounded-lg">
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="h-36 flex items-center justify-center text-gray-400">
                                            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 p-5 sm:p-6">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-lg font-bold text-brand-navy">{{ $property->title }}</h3>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-3 py-1 font-semibold text-xs text-brand-orange uppercase tracking-wider">
                                            {{ __('Pending verification') }}
                                        </span>
                                        @if ($property->rejection_reason)
                                            <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 font-semibold text-xs text-red-600 uppercase tracking-wider">
                                                {{ __('Rejected') }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ ucfirst($property->type) }} · {{ $property->city }}, {{ $property->state }} ·
                                        {{ $property->bedrooms }} {{ __('bed') }} · {{ $property->bathrooms }} {{ __('bath') }} ·
                                        {{ __('Available from :date', ['date' => $property->available_from?->format('d M Y')]) }}
                                    </p>

                                    <p class="mt-2 text-xl font-extrabold text-brand-teal">
                                        {{ __('RM :amount', ['amount' => number_format((float) $property->price_per_month, 0)]) }}
                                        <span class="text-sm font-medium text-gray-500">{{ __('/month') }}</span>
                                    </p>

                                    <p class="mt-3 text-sm text-gray-600 line-clamp-3">{{ $property->description }}</p>

                                    <div class="mt-4 rounded-xl bg-gray-50 border border-gray-100 p-4">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Landlord') }}</p>
                                        <p class="mt-1 text-sm font-semibold text-brand-navy">{{ $property->landlord->name }}</p>
                                        <a href="https://wa.me/{{ $property->landlord->phone }}" target="_blank" rel="noopener"
                                           class="mt-1 inline-flex items-center gap-1.5 text-sm font-medium text-brand-teal hover:text-brand-teal-dark">
                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                            </svg>
                                            {{ $property->landlord->phone }}
                                        </a>
                                    </div>

                                    <div class="mt-5">
                                        <form method="POST" action="{{ route('admin.verifications.approve', $property) }}"
                                              class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                                            @csrf
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Verification checklist') }}</p>
                                            <div class="mt-3 space-y-2.5">
                                                <label class="flex items-start gap-2.5 text-sm text-gray-700">
                                                    <input type="checkbox" name="check_phone_confirmed" value="1"
                                                           class="mt-1 w-4 h-4 rounded border-gray-300 text-brand-teal focus:ring-brand-teal">
                                                    <span>{{ __('Called or WhatsApped the landlord and confirmed the listing') }}</span>
                                                </label>
                                                <label class="flex items-start gap-2.5 text-sm text-gray-700">
                                                    <input type="checkbox" name="check_photos_original" value="1"
                                                           class="mt-1 w-4 h-4 rounded border-gray-300 text-brand-teal focus:ring-brand-teal">
                                                    <span>{{ __('Photos checked with a reverse image search (not copied)') }}</span>
                                                </label>
                                                <label class="flex items-start gap-2.5 text-sm text-gray-700">
                                                    <input type="checkbox" name="check_ownership_sighted" value="1"
                                                           class="mt-1 w-4 h-4 rounded border-gray-300 text-brand-teal focus:ring-brand-teal">
                                                    <span>{{ __('Ownership document sighted (e.g. assessment tax bill, utility bill or owner authorisation letter), not stored') }}</span>
                                                </label>
                                            </div>
                                            <button type="submit"
                                                    class="mt-4 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                </svg>
                                                {{ __('Approve') }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.verifications.reject', $property) }}"
                                              class="mt-3 flex flex-wrap items-center gap-3"
                                              class="flex flex-wrap items-center gap-3"
                                              onsubmit="return this.querySelector('[name=reason]').reportValidity();">
                                            @csrf
                                            <input type="text" name="reason" required maxlength="255"
                                                   value="{{ old('reason') }}"
                                                   placeholder="{{ __('Short reason, e.g. blurry photos') }}"
                                                   class="w-64 border-gray-300 focus:border-brand-orange focus:ring-brand-orange rounded-full shadow-sm text-sm">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                                </svg>
                                                {{ __('Reject') }}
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
