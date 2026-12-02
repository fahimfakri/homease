<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ __('My requests') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-auth-session-status :status="session('status')" />

            @if ($requests->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8 text-center">
                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
                        <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('No rental requests yet') }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ __('Find a home you like and send a request to the landlord.') }}</p>
                    <a href="{{ route('properties.index') }}"
                       class="mt-6 inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-full bg-brand-orange text-white text-sm font-semibold hover:bg-brand-orange-dark transition">
                        {{ __('Browse homes') }}
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($requests as $request)
                        @php
                            $property = $request->property;
                            $image = $property->firstImage();
                            $price = 'RM '.number_format((float) $property->price_per_month, 0);
                        @endphp

                        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="sm:flex">
                                <!-- Property photo -->
                                <div class="sm:w-64 sm:shrink-0 h-48 sm:h-auto bg-gray-100">
                                    <a href="{{ route('properties.show', $property) }}" class="block w-full h-full">
                                        @if ($image)
                                            <img src="{{ Storage::url($image->path) }}" alt="{{ $property->title }}"
                                                 class="w-full h-full object-cover" loading="lazy">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </a>
                                </div>

                                <!-- Details -->
                                <div class="flex-1 p-5 sm:p-6">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <a href="{{ route('properties.show', $property) }}"
                                               class="text-lg font-bold text-brand-navy hover:text-brand-teal transition line-clamp-1">
                                                {{ $property->title }}
                                            </a>
                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $property->city }}, {{ $property->state }}
                                                <span class="mx-1">·</span>
                                                <span class="font-semibold text-brand-teal">{{ $price }}</span> / {{ __('month') }}
                                            </p>
                                        </div>
                                        @include('rental-requests.partials.status-badge', ['status' => $request->status])
                                    </div>

                                    <dl class="mt-4 grid gap-x-8 gap-y-2 sm:grid-cols-2 text-sm">
                                        <div class="flex justify-between sm:block">
                                            <dt class="text-gray-500">{{ __('Move-in date') }}</dt>
                                            <dd class="font-semibold text-brand-navy">{{ $request->move_in_date->format('d M Y') }}</dd>
                                        </div>
                                        <div class="flex justify-between sm:block">
                                            <dt class="text-gray-500">{{ __('Duration') }}</dt>
                                            <dd class="font-semibold text-brand-navy">{{ $request->duration_months }} {{ __('months') }}</dd>
                                        </div>
                                    </dl>

                                    @if ($request->message)
                                        <p class="mt-3 text-sm text-gray-600 line-clamp-2">
                                            <span class="font-semibold text-gray-500">{{ __('Your message') }}:</span>
                                            {{ $request->message }}
                                        </p>
                                    @endif

                                    @if ($request->landlord_note)
                                        <div class="mt-3 rounded-xl bg-gray-50 border border-gray-100 px-4 py-3 text-sm text-gray-600">
                                            <span class="font-semibold text-gray-500">{{ __('Landlord\'s note') }}:</span>
                                            {{ $request->landlord_note }}
                                        </div>
                                    @endif

                                    <div class="mt-4 flex flex-wrap gap-3">
                                        @if ($request->status === 'accepted')
                                            @php
                                                $waMessage = __("Hi, my HomeEase request for ':title' was accepted. Can we arrange a viewing?", ['title' => $property->title]);
                                                $waLink = 'https://wa.me/'.$property->landlord->phone.'?text='.rawurlencode($waMessage);
                                            @endphp
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-3 rounded-full font-semibold text-sm text-white bg-[#25D366] hover:bg-[#1eb355] transition">
                                                <svg class="w-5 h-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                                                    <path d="M16.04 4c-6.63 0-12 5.36-12 11.97 0 2.11.56 4.17 1.61 5.99L4 28l6.2-1.62a12.06 12.06 0 0 0 5.84 1.5h.01c6.62 0 11.99-5.36 11.99-11.97 0-3.2-1.25-6.2-3.51-8.46A11.93 11.93 0 0 0 16.04 4Zm0 21.87h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.81 1 1.02-3.71-.24-.38a9.86 9.86 0 0 1-1.51-5.23c0-5.51 4.49-9.99 10.01-9.99a9.9 9.9 0 0 1 7.06 2.93 9.87 9.87 0 0 1 2.92 7.03c0 5.51-4.49 9.94-10.04 9.94Zm5.49-7.48c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.96 1.18-.18.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.49-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.46.13-.61.14-.13.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.25-.6-.5-.48-.68-.49h-.58c-.2 0-.53.08-.8.38-.28.3-1.06 1.03-1.06 2.52 0 1.48 1.08 2.91 1.23 3.11.15.2 2.12 3.24 5.14 4.54.72.31 1.28.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.12-.28-.2-.58-.35Z"/>
                                                </svg>
                                                {{ __('Message the landlord') }}
                                            </a>
                                        @elseif ($request->status === 'pending')
                                            <form method="POST" action="{{ route('tenant.requests.cancel', $request) }}"
                                                  onsubmit="return confirm('{{ __('Cancel this rental request?') }}');">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-full border border-gray-200 text-gray-600 text-sm font-semibold hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition">
                                                    {{ __('Cancel request') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
