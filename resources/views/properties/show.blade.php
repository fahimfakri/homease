@php
    $firstName = strtok($property->landlord->name, ' ');
    $photos = $property->images;
    $price = 'RM '.number_format((float) $property->price_per_month, 0);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-brand-navy leading-tight line-clamp-1">
                {{ $property->title }}
            </h2>
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('properties.index') }}"
               class="inline-flex items-center gap-2 self-start px-4 py-2 rounded-full border border-gray-200 text-gray-600 text-sm font-semibold hover:bg-gray-50 transition">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                {{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($isPreview)
                <div class="mb-6 rounded-2xl border border-brand-orange/30 bg-orange-50 px-5 py-4 text-sm font-medium text-brand-orange">
                    {{ __('This listing is still being verified and is only visible to you. It is not shown to tenants yet.') }}
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-3 reveal-up">
                <!-- Left column: gallery + details -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Gallery -->
                    <div x-data="{
                        photos: @js($photos->map(fn ($image) => $image->url())->values()->all()),
                        current: 0,
                        next() { if (this.photos.length) this.current = (this.current + 1) % this.photos.length },
                        prev() { if (this.photos.length) this.current = (this.current - 1 + this.photos.length) % this.photos.length },
                        select(i) { this.current = i }
                    }" class="bg-white shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 overflow-hidden">
                        <!-- Main photo -->
                        <div class="relative bg-gray-100 aspect-[4/3]">
                            @if ($photos->isNotEmpty())
                                <template x-for="(photo, i) in photos" :key="i">
                                    <img x-show="current === i" x-transition.opacity.duration.400ms :src="photo" alt="{{ $property->title }}"
                                         class="absolute inset-0 w-full h-full object-cover">
                                </template>

                                @if ($photos->count() > 1)
                                    <button type="button" @click="prev()" aria-label="{{ __('Previous photo') }}"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-11 h-11 rounded-full bg-white/90 text-brand-navy shadow hover:bg-white transition">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                        </svg>
                                    </button>
                                    <button type="button" @click="next()" aria-label="{{ __('Next photo') }}"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-11 h-11 rounded-full bg-white/90 text-brand-navy shadow hover:bg-white transition">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </button>
                                    <span class="absolute bottom-3 right-3 rounded-full bg-black/60 px-3 py-1 text-xs font-semibold text-white" x-text="`${current + 1} / ${photos.length}`"></span>
                                @endif
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                                    </svg>
                                </div>
                            @endif

                            @if ($property->is_verified)
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-3 py-1 font-semibold text-xs text-brand-teal uppercase tracking-wider shadow-sm">
                                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    {{ __('Verified by HomeEase') }}
                                </span>
                            @endif

                            @if ($property->is_verified && $property->verified_at)
                                <div class="p-4 sm:p-6 border-b border-gray-100 bg-teal-50/50">
                                    <p class="text-sm font-semibold text-brand-teal">{{ __('Verified by HomeEase') }}</p>
                                    <p class="mt-0.5 text-xs text-teal-800/80">
                                        {{ __('Phone confirmed, photos checked, ownership document sighted on :date', ['date' => $property->verified_at->format('d M Y')]) }}
                                    </p>
                                </div>
                            @endif

                            @if ($property->is_sample)
                                <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-brand-navy/85 px-3 py-1 font-semibold text-xs text-white uppercase tracking-wider shadow-sm">
                                    {{ __('Sample') }}
                                </span>
                            @endif
                        </div>

                        <!-- Thumbnails -->
                        @if ($photos->count() > 1)
                            <div class="p-4 flex gap-3 overflow-x-auto">
                                @foreach ($photos as $index => $image)
                                    <button type="button" @click="select({{ $index }})"
                                            :class="current === {{ $index }} ? 'ring-2 ring-brand-teal rounded-xl' : 'opacity-70 hover:opacity-100 rounded-xl transition'"
                                            class="shrink-0 w-24 h-20" aria-label="{{ __('View photo :number', ['number' => $index + 1]) }}">
                                        <img src="{{ $image->url() }}" alt=""
                                             class="w-full h-full object-cover rounded-xl">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8">
                        <h3 class="text-lg font-bold text-brand-navy">{{ __('About this home') }}</h3>
                        <p class="mt-4 text-gray-600 leading-relaxed whitespace-pre-line">{{ $property->description }}</p>
                    </div>

                    <!-- How we verify landlords -->
                    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8">
                        <h3 class="text-lg font-bold text-brand-navy">{{ __('How we verify landlords') }}</h3>
                        <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                            {{ __('Before a listing is approved, our team calls or messages the landlord to confirm it, checks the photos against a reverse image search, and sights an ownership document such as an assessment tax bill or utility bill. We never store these documents, and every listing goes through these checks again if its key details change.') }}
                        </p>
                    </div>
                </div>

                <!-- Right column: price, details, contact -->
                <div class="space-y-6">
                    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8">
                        <p class="text-3xl font-extrabold text-brand-teal">
                            {{ $price }}<span class="text-base font-medium text-gray-500"> / {{ __('month') }}</span>
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            {{ $property->city }}, {{ $property->state }}
                        </p>

                        <dl class="mt-6 divide-y divide-gray-100">
                            <div class="flex justify-between py-3">
                                <dt class="text-sm text-gray-500">{{ __('Type') }}</dt>
                                <dd class="text-sm font-semibold text-brand-navy">{{ ucfirst($property->type) }}</dd>
                            </div>
                            <div class="flex justify-between py-3">
                                <dt class="text-sm text-gray-500">{{ __('Bedrooms') }}</dt>
                                <dd class="text-sm font-semibold text-brand-navy">{{ $property->bedrooms }}</dd>
                            </div>
                            <div class="flex justify-between py-3">
                                <dt class="text-sm text-gray-500">{{ __('Bathrooms') }}</dt>
                                <dd class="text-sm font-semibold text-brand-navy">{{ $property->bathrooms }}</dd>
                            </div>
                            <div class="flex justify-between py-3">
                                <dt class="text-sm text-gray-500">{{ __('Furnishing') }}</dt>
                                <dd class="text-sm font-semibold text-brand-navy">{{ __(ucfirst($property->furnishing)) }}{{ $property->furnishing === 'partly' ? ' '.__('furnished') : '' }}</dd>
                            </div>
                            @if ($property->type === 'room')
                                <div class="flex justify-between py-3">
                                    <dt class="text-sm text-gray-500">{{ __('Gender preference') }}</dt>
                                    <dd class="text-sm font-semibold text-brand-navy">{{ __(ucfirst($property->gender_preference)) }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between py-3">
                                <dt class="text-sm text-gray-500">{{ __('Status') }}</dt>
                                <dd class="text-sm font-semibold {{ $property->status === 'available' ? 'text-brand-teal' : 'text-gray-500' }}">
                                    {{ __(ucfirst($property->status)) }}
                                </dd>
                            </div>
                            @if ($property->available_from)
                                <div class="flex justify-between py-3">
                                    <dt class="text-sm text-gray-500">{{ __('Available from') }}</dt>
                                    <dd class="text-sm font-semibold text-brand-navy">{{ $property->available_from->format('d M Y') }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between py-3">
                                <dt class="text-sm text-gray-500">{{ __('Area') }}</dt>
                                <dd class="text-sm font-semibold text-brand-navy text-right">{{ $property->area }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Landlord + contact -->
                    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Listed by') }}</p>
                        <p class="mt-1 text-lg font-bold text-brand-navy">{{ $firstName }}</p>

                        @if (auth()->user()?->isTenant())
                            @if (session('error'))
                                <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-600">
                                    {{ session('error') }}
                                </div>
                            @endif
                            @if ($pendingRequest)
                                <div class="mt-5 rounded-2xl bg-teal-50 border border-brand-teal/20 px-5 py-4">
                                    <p class="flex items-center gap-2 text-sm font-semibold text-brand-teal">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        {{ __('Request sent — Pending') }}
                                    </p>
                                    <p class="mt-1 text-xs text-teal-800/80">
                                        {{ __('The landlord will review your request and get back to you soon.') }}
                                    </p>
                                    <a href="{{ route('tenant.requests.index') }}"
                                       class="mt-3 inline-flex items-center justify-center w-full min-h-[44px] px-6 py-3 rounded-full border border-brand-teal text-brand-teal text-sm font-semibold hover:bg-white transition">
                                        {{ __('View my requests') }}
                                    </a>
                                </div>
                            @elseif ($property->is_verified && $property->status === 'available')
                                <div class="mt-5" x-data="{ submitting: false }">
                                    <form method="POST" action="{{ route('tenant.requests.store', $property) }}" class="space-y-4"
                                          x-on:submit="submitting = true">
                                        @csrf

                                        <div>
                                            <x-input-label for="move_in_date" :value="__('Move-in date')" />
                                            <x-text-input id="move_in_date" name="move_in_date" type="date"
                                                          :value="old('move_in_date')" required
                                                          class="mt-1 block w-full" />
                                            @error('move_in_date') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <x-input-label for="duration_months" :value="__('Duration (months)')" />
                                            <select id="duration_months" name="duration_months" required
                                                    class="mt-1 block w-full border-gray-300 focus:border-brand-teal focus:ring-brand-teal rounded-md shadow-sm">
                                                @for ($months = 1; $months <= 24; $months++)
                                                    <option value="{{ $months }}" @selected(old('duration_months') == $months)>{{ $months }}</option>
                                                @endfor
                                            </select>
                                            @error('duration_months') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <x-input-label for="message" :value="__('Message to the landlord (optional)')" />
                                            <textarea id="message" name="message" rows="4" maxlength="1000"
                                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-brand-teal focus:ring-brand-teal"
                                                      placeholder="{{ __('Tell the landlord a little about yourself...') }}">{{ old('message') }}</textarea>
                                            @error('message') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <p class="text-xs text-gray-500 flex items-start gap-1.5">
                                            <svg class="w-4 h-4 shrink-0 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                            </svg>
                                            {{ __('Your name and phone number will be shared with the landlord.') }}
                                        </p>

                                        <button type="submit"
                                                x-bind:disabled="submitting"
                                                x-bind:class="submitting ? 'opacity-60 cursor-not-allowed' : ''"
                                                class="inline-flex items-center justify-center w-full min-h-[44px] px-6 py-3 rounded-full font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
                                            <span x-show="! submitting">{{ __('Request to rent') }}</span>
                                            <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                                <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 0 1 4 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                {{ __('Sending...') }}
                                            </span>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endif

                        <div class="mt-5">
                            @auth
                                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center gap-2 w-full min-h-[44px] px-6 py-3 rounded-full font-semibold text-white bg-[#25D366] hover:bg-[#1eb355] transition">
                                    <svg class="w-5 h-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                                        <path d="M16.04 4c-6.63 0-12 5.36-12 11.97 0 2.11.56 4.17 1.61 5.99L4 28l6.2-1.62a12.06 12.06 0 0 0 5.84 1.5h.01c6.62 0 11.99-5.36 11.99-11.97 0-3.2-1.25-6.2-3.51-8.46A11.93 11.93 0 0 0 16.04 4Zm0 21.87h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.81 1 1.02-3.71-.24-.38a9.86 9.86 0 0 1-1.51-5.23c0-5.51 4.49-9.99 10.01-9.99a9.9 9.9 0 0 1 7.06 2.93 9.87 9.87 0 0 1 2.92 7.03c0 5.51-4.49 9.94-10.04 9.94Zm5.49-7.48c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.96 1.18-.18.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.49-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.46.13-.61.14-.13.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.25-.6-.5-.48-.68-.49h-.58c-.2 0-.53.08-.8.38-.28.3-1.06 1.03-1.06 2.52 0 1.48 1.08 2.91 1.23 3.11.15.2 2.12 3.24 5.14 4.54.72.31 1.28.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.12-.28-.2-.58-.35Z"/>
                                    </svg>
                                    {{ __('WhatsApp the landlord') }}
                                </a>
                                <p class="mt-3 text-xs text-gray-400 text-center">
                                    {{ __('Your message opens in WhatsApp — the landlord\'s number stays private.') }}
                                </p>
                            @else
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">{{ __('Log in to contact the landlord') }}</p>
                                    <a href="{{ route('login') }}"
                                       class="mt-3 inline-flex items-center justify-center w-full min-h-[44px] px-6 py-3 rounded-full font-semibold text-white bg-brand-teal hover:bg-brand-teal-dark transition">
                                        {{ __('Log in') }}
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>

                    @if (auth()->user()?->isTenant())
                        <!-- Report this listing -->
                        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8" x-data="{ open: false }">
                            <button type="button" @click="open = ! open"
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-red-600 transition">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                                {{ __('Report this listing') }}
                            </button>

                            <div x-show="open" x-cloak class="mt-4">
                                @if (session('report_sent'))
                                    <div class="rounded-2xl bg-teal-50 border border-brand-teal/20 px-5 py-4">
                                        <p class="text-sm font-semibold text-brand-teal">{{ __('Thanks, our admin will review this listing.') }}</p>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('tenant.reports.store', $property) }}" class="space-y-4">
                                        @csrf

                                        <div>
                                            <x-input-label for="reason" :value="__('Reason')" />
                                            <select id="reason" name="reason" required
                                                    class="mt-1 block w-full border-gray-300 focus:border-brand-orange focus:ring-brand-orange rounded-md shadow-sm">
                                                @foreach (\App\Models\ListingReport::REASONS as $reason)
                                                    <option value="{{ $reason }}" @selected(old('reason') === $reason)>{{ __(ucfirst($reason)) }}</option>
                                                @endforeach
                                            </select>
                                            <x-input-error class="mt-2" :messages="$errors->get('reason')" />
                                        </div>

                                        <div>
                                            <x-input-label for="details" :value="__('Details (optional)')" />
                                            <textarea id="details" name="details" rows="3" maxlength="500"
                                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-brand-orange focus:ring-brand-orange"
                                                      placeholder="{{ __('Tell us briefly what is wrong...') }}">{{ old('details') }}</textarea>
                                            <x-input-error class="mt-2" :messages="$errors->get('details')" />
                                        </div>

                                        <button type="submit"
                                                class="inline-flex items-center justify-center min-h-[44px] w-full px-6 py-3 rounded-full border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                            {{ __('Send report') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
