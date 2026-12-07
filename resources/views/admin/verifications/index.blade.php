<x-app-layout>
    <x-slot name="header">
        <x-page-heading title="{{ __('Listings to Verify') }}"
                        subtitle="{{ __('Check each listing against the verification checklist before approving it.') }}" />
    </x-slot>

    <x-auth-session-status :status="session('status')" />

    @if (session('error'))
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-600 shadow-sm">
            <x-icon name="warning" class="w-5 h-5 shrink-0 mt-0.5" />
            {{ session('error') }}
        </div>
    @endif

    @if ($properties->isEmpty())
        <x-empty-state icon="check-circle" title="{{ __('Nothing to verify') }}"
                       message="{{ __('All listings have been reviewed.') }}" />
    @else
        <div class="grid gap-6">
            @foreach ($properties as $property)
                <div class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
                    <div class="flex flex-col lg:flex-row">
                        <!-- Photos -->
                        <div class="lg:w-72 bg-slate-50 shrink-0 p-3 lg:border-e border-b lg:border-b-0 border-gray-100">
                            <div class="grid grid-cols-3 lg:grid-cols-2 gap-1.5">
                                @if ($property->images->isNotEmpty())
                                    @foreach ($property->images->take(6) as $image)
                                        <img src="{{ $image->url() }}" alt="{{ $property->title }}"
                                             class="w-full h-24 lg:h-28 object-cover rounded-lg" loading="lazy">
                                    @endforeach
                                @else
                                    <div class="col-span-3 lg:col-span-2 h-36 flex items-center justify-center text-gray-400 rounded-xl bg-gradient-to-br from-teal-100 to-teal-50">
                                        <x-icon name="photo" class="w-10 h-10" />
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex-1 p-5 sm:p-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-lg font-bold text-brand-navy">{{ $property->title }}</h3>
                                @if ($property->rejection_reason)
                                    <x-status-badge status="rejected" />
                                    <span class="text-sm text-rose-500">{{ $property->rejection_reason }}</span>
                                @else
                                    <x-status-badge status="pending" />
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

                            <div class="mt-4 flex items-center gap-3 rounded-xl bg-slate-50 border border-gray-100 px-4 py-3">
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-teal/10 text-brand-teal font-bold shrink-0">
                                    {{ strtoupper(substr($property->landlord->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Landlord') }}</p>
                                    <p class="text-sm font-semibold text-brand-navy truncate">{{ $property->landlord->name }}</p>
                                </div>
                                <a href="https://wa.me/{{ $property->landlord->phone }}" target="_blank" rel="noopener"
                                   class="ms-auto inline-flex items-center gap-1.5 text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition shrink-0">
                                    <x-icon name="phone" class="w-4 h-4" />
                                    {{ $property->landlord->phone }}
                                </a>
                            </div>

                            <div class="mt-5 grid gap-4 lg:grid-cols-2">
                                <!-- Approve with checklist -->
                                <form method="POST" action="{{ route('admin.verifications.approve', $property) }}"
                                      class="rounded-2xl border border-teal-100 bg-teal-50/50 p-4 sm:p-5">
                                    @csrf
                                    <p class="text-xs font-bold text-brand-teal uppercase tracking-wider flex items-center gap-1.5">
                                        <x-icon name="shield-check" class="w-4 h-4" />
                                        {{ __('Verification checklist') }}
                                    </p>
                                    <div class="mt-3 space-y-3">
                                        <label class="flex items-start gap-3 text-sm text-gray-700 cursor-pointer group">
                                            <input type="checkbox" name="check_phone_confirmed" value="1"
                                                   class="mt-0.5 w-5 h-5 rounded border-gray-300 text-brand-teal focus:ring-brand-teal/50">
                                            <span class="inline-flex items-start gap-1.5">
                                                <x-icon name="phone" class="w-4 h-4 mt-0.5 text-brand-teal shrink-0" />
                                                <span>{{ __('Called or WhatsApped the landlord and confirmed the listing') }}</span>
                                            </span>
                                        </label>
                                        <label class="flex items-start gap-3 text-sm text-gray-700 cursor-pointer group">
                                            <input type="checkbox" name="check_photos_original" value="1"
                                                   class="mt-0.5 w-5 h-5 rounded border-gray-300 text-brand-teal focus:ring-brand-teal/50">
                                            <span class="inline-flex items-start gap-1.5">
                                                <x-icon name="camera" class="w-4 h-4 mt-0.5 text-brand-teal shrink-0" />
                                                <span>{{ __('Photos checked with a reverse image search (not copied)') }}</span>
                                            </span>
                                        </label>
                                        <label class="flex items-start gap-3 text-sm text-gray-700 cursor-pointer group">
                                            <input type="checkbox" name="check_ownership_sighted" value="1"
                                                   class="mt-0.5 w-5 h-5 rounded border-gray-300 text-brand-teal focus:ring-brand-teal/50">
                                            <span class="inline-flex items-start gap-1.5">
                                                <x-icon name="funnel" class="w-4 h-4 mt-0.5 text-brand-teal shrink-0" />
                                                <span>{{ __('Ownership document sighted (e.g. assessment tax bill, utility bill or owner authorisation letter), not stored') }}</span>
                                            </span>
                                        </label>
                                    </div>
                                    <button type="submit"
                                            class="mt-4 inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full bg-brand-teal text-white text-sm font-bold shadow-md shadow-brand-teal/25 hover:bg-brand-teal-dark hover:-translate-y-0.5 transition">
                                        <x-icon name="check" class="w-4 h-4" />
                                        {{ __('Approve') }}
                                    </button>
                                </form>

                                <!-- Reject with reason -->
                                <form method="POST" action="{{ route('admin.verifications.reject', $property) }}"
                                      class="rounded-2xl border border-gray-100 bg-slate-50 p-4 sm:p-5"
                                      onsubmit="return this.querySelector('[name=reason]').reportValidity();">
                                    @csrf
                                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider flex items-center gap-1.5">
                                        <x-icon name="warning" class="w-4 h-4" />
                                        {{ __('Reject this listing') }}
                                    </p>
                                    <input type="text" name="reason" required maxlength="255"
                                           value="{{ old('reason') }}"
                                           placeholder="{{ __('Short reason, e.g. blurry photos') }}"
                                           class="mt-3 block w-full border-gray-300 focus:border-brand-orange focus:ring-brand-orange/50 rounded-full shadow-sm text-sm">
                                    <button type="submit"
                                            class="mt-4 inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full border border-rose-200 text-rose-600 text-sm font-bold hover:bg-rose-50 transition">
                                        <x-icon name="x" class="w-4 h-4" />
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
</x-app-layout>
