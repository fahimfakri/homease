@props(['property'])

@php
    $image = $property->firstImage();
    $price = 'RM '.number_format((float) $property->price_per_month, 0);
    $furnishing = $property->furnishing === 'partly' ? __('Partly furnished') : ($property->furnishing === 'fully' ? __('Fully furnished') : __('Unfurnished'));
@endphp

<a href="{{ route('properties.show', $property) }}"
   class="group bg-white overflow-hidden rounded-2xl shadow-md shadow-gray-200/60 border border-gray-100 hover:shadow-xl hover:-translate-y-1 hover:border-brand-teal/40 transition duration-300 flex flex-col">
    <!-- Cover photo -->
    <div class="relative aspect-[4/3] overflow-hidden {{ $image ? '' : 'bg-gradient-to-br from-teal-100 via-teal-50 to-brand-navy/10' }}">
        @if ($image)
            <img src="{{ $image->url() }}" alt="{{ $property->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center text-brand-teal/40">
                <svg class="w-14 h-14" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                </svg>
            </div>
        @endif

        {{-- Gradient so the price badge stays readable on any photo --}}
        @if ($image)
            <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/50 via-transparent to-transparent pointer-events-none"></div>
        @endif

        @if ($property->is_verified)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-emerald-500/95 px-3 py-1 font-semibold text-xs text-white uppercase tracking-wider shadow-sm backdrop-blur">
                <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 6.386-6.386a2.25 2.25 0 1 1 3.182 3.182l-10.4 10.4a3 3 0 0 1-.995.676l-3.95 1.442a1 1 0 0 1-1.275-1.196l.858-3.46a3 3 0 0 1 .585-.98Z" />
                </svg>
                {{ __('Verified') }}
            </span>
        @endif

        <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-white/90 px-3 py-1 font-semibold text-xs text-brand-navy uppercase tracking-wider shadow-sm backdrop-blur">
            {{ ucfirst($property->type) }}
        </span>

        @if ($property->is_sample)
            <span class="absolute top-12 right-3 inline-flex items-center rounded-full bg-brand-navy/85 px-3 py-1 font-semibold text-xs text-white uppercase tracking-wider shadow-sm">
                {{ __('Sample') }}
            </span>
        @endif

        <span class="absolute bottom-3 left-3 rounded-xl bg-white/95 backdrop-blur px-3 py-1.5 shadow-md">
            <span class="text-lg font-extrabold text-brand-navy">{{ $price }}</span>
            <span class="text-sm font-medium text-gray-500">/{{ __('month') }}</span>
        </span>
    </div>

    <div class="p-5 flex flex-col flex-1">
        <h3 class="text-base font-bold text-brand-navy line-clamp-2 group-hover:text-brand-teal transition">
            {{ $property->title }}
        </h3>

        <p class="mt-1 text-sm text-gray-500 line-clamp-1 inline-flex items-center gap-1.5">
            <svg class="w-4 h-4 shrink-0 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            {{ $property->city }}, {{ $property->state }}
        </p>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-600">
            <span class="inline-flex items-center gap-1.5" title="{{ __('Bedrooms') }}">
                <svg class="w-4 h-4 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                </svg>
                {{ $property->bedrooms }} {{ __('bed') }}
            </span>
            <span class="inline-flex items-center gap-1.5" title="{{ __('Bathrooms') }}">
                <svg class="w-4 h-4 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                </svg>
                {{ $property->bathrooms }} {{ __('bath') }}
            </span>
            <span class="inline-flex items-center gap-1.5" title="{{ $furnishing }}">
                <svg class="w-4 h-4 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3.75h12M6.75 3.75v11.5a1.5 1.5 0 0 1-3 0V11m13.5-7.25v11.5a1.5 1.5 0 0 0 3 0V11M4 21h16" />
                </svg>
                {{ $furnishing }}
            </span>
        </div>

        <p class="mt-3 pt-3 border-t border-gray-100 text-sm font-semibold text-brand-teal group-hover:translate-x-1 transition-transform">
            {{ __('View details') }} &rarr;
        </p>
    </div>
</a>
