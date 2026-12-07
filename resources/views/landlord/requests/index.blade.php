@php
    use App\Models\RentalRequest;
@endphp

<x-app-layout>
    <x-slot name="header">
        <x-page-heading title="{{ __('Rental requests') }}"
                        subtitle="{{ __('Accept or decline tenants who want to rent your listings.') }}" />
    </x-slot>

    <x-auth-session-status :status="session('status')" />

    @if ($requests->isEmpty())
        <x-empty-state icon="inbox" title="{{ __('No rental requests yet') }}"
                       message="{{ __('When tenants request to rent your listings, they will appear here.') }}" />
    @else
        <div class="space-y-6">
            @foreach ($requests as $request)
                @php
                    $property = $request->property;
                    $tenant = $request->tenant;
                    $isPending = $request->status === RentalRequest::STATUSES[0];
                    $hasWhatsApp = $request->status === RentalRequest::STATUSES[1] || $request->status === RentalRequest::STATUSES[2];
                    $tenantFirstName = strtok($tenant->name, ' ');

                    if ($hasWhatsApp) {
                        $note = trim((string) $request->landlord_note);
                        $waMessage = $request->status === RentalRequest::STATUSES[1]
                            ? __("Hi :first_name, your HomeEase request for ':title' has been accepted.", [
                                'first_name' => $tenantFirstName,
                                'title' => $property->title,
                            ])
                            : __("Hi :first_name, sorry, your HomeEase request for ':title' was not accepted.", [
                                'first_name' => $tenantFirstName,
                                'title' => $property->title,
                            ]);

                        if ($note !== '') {
                            $waMessage .= ' '.$note;
                        }

                        if ($request->status === RentalRequest::STATUSES[1]) {
                            $waMessage .= ' '.__("Let's arrange a viewing.");
                        }

                        $waLink = 'https://wa.me/'.$tenant->phone.'?text='.rawurlencode($waMessage);
                    }
                @endphp

                <div class="bg-white shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="flex flex-col sm:flex-row">
                        <!-- Listing thumbnail -->
                        <div class="sm:w-56 h-44 sm:h-auto bg-gradient-to-br from-teal-100 to-teal-50 shrink-0">
                            <a href="{{ route('properties.show', $property) }}" class="block w-full h-full">
                                @if ($image = $property->firstImage())
                                    <img src="{{ $image->url() }}" alt="{{ $property->title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-brand-teal/40">
                                        <x-icon name="photo" class="w-10 h-10" />
                                    </div>
                                @endif
                            </a>
                        </div>

                        <div class="flex-1 p-5 sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5">
                                        <x-icon name="clock" class="w-3.5 h-3.5" />
                                        {{ __('Requested') }} {{ $request->created_at->diffForHumans() }}
                                    </p>
                                    <a href="{{ route('properties.show', $property) }}"
                                       class="mt-1 block text-lg font-bold text-brand-navy hover:text-brand-teal transition line-clamp-1">
                                        {{ $property->title }}
                                    </a>
                                </div>
                                @include('rental-requests.partials.status-badge', ['status' => $request->status])
                            </div>

                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-xl bg-teal-50/60 border border-teal-100 px-4 py-3">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Tenant') }}</p>
                                    <p class="mt-1 text-sm font-bold text-brand-navy">{{ $tenant->name }}</p>
                                    <a href="tel:{{ $tenant->phone }}" class="mt-0.5 flex items-center gap-1.5 text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                                        <x-icon name="phone" class="w-4 h-4" />
                                        {{ $tenant->phone }}
                                    </a>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-gray-100 px-4 py-3">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Rental plan') }}</p>
                                    <p class="mt-1 text-sm font-semibold text-brand-navy flex items-center gap-1.5">
                                        <x-icon name="calendar" class="w-4 h-4 text-brand-teal shrink-0" />
                                        {{ __('Move-in') }} {{ $request->move_in_date->format('d M Y') }}
                                        <span class="mx-0.5 text-gray-300">·</span>
                                        {{ $request->duration_months }} {{ __('months') }}
                                    </p>
                                </div>
                            </div>

                            @if ($request->message)
                                <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-slate-50 border border-gray-100 px-4 py-3 text-sm text-gray-600">
                                    <x-icon name="chat" class="w-4 h-4 mt-0.5 text-gray-400 shrink-0" />
                                    <span><span class="font-semibold text-gray-500">{{ __('Message') }}:</span>
                                        {{ $request->message }}</span>
                                </div>
                            @endif

                            @if ($isPending)
                                <div class="mt-5 grid gap-4 lg:grid-cols-2">
                                    <form method="POST" action="{{ route('landlord.requests.accept', $request) }}" class="space-y-2 rounded-2xl border border-teal-100 bg-teal-50/40 p-4">
                                        @csrf
                                        <input type="hidden" name="decision" value="accept">
                                        <x-input-label for="accept-note-{{ $request->id }}" :value="__('Note to tenant (optional)')" />
                                        <textarea id="accept-note-{{ $request->id }}" name="landlord_note" rows="2" maxlength="500"
                                                  class="block w-full border-gray-300 rounded-xl shadow-sm focus:border-brand-teal focus:ring-brand-teal text-sm bg-white"
                                                  placeholder="{{ __('e.g. Available for viewing this weekend.') }}"></textarea>
                                        @error('landlord_note') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                                        <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 w-full min-h-[44px] px-6 py-3 rounded-full font-bold text-sm text-white bg-brand-teal hover:bg-brand-teal-dark shadow-md shadow-brand-teal/25 transition">
                                            <x-icon name="check" class="w-4 h-4" />
                                            {{ __('Accept') }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('landlord.requests.reject', $request) }}" class="space-y-2 rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                                        @csrf
                                        <input type="hidden" name="decision" value="reject">
                                        <x-input-label for="reject-note-{{ $request->id }}" :value="__('Note to tenant (optional)')" />
                                        <textarea id="reject-note-{{ $request->id }}" name="landlord_note" rows="2" maxlength="500"
                                                  class="block w-full border-gray-300 rounded-xl shadow-sm focus:border-rose-500 focus:ring-rose-500/50 text-sm bg-white"
                                                  placeholder="{{ __('e.g. The room has already been rented.') }}"></textarea>
                                        @error('landlord_note') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                                        <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 w-full min-h-[44px] px-6 py-3 rounded-full font-bold text-sm text-white bg-rose-500 hover:bg-rose-600 shadow-md shadow-rose-500/25 transition">
                                            <x-icon name="x" class="w-4 h-4" />
                                            {{ __('Reject') }}
                                        </button>
                                    </form>
                                </div>
                            @elseif (isset($waLink))
                                <div class="mt-5 flex flex-wrap items-center gap-3">
                                    @if ($request->landlord_note)
                                        <p class="flex-1 min-w-[240px] text-sm text-gray-600">
                                            <span class="font-semibold text-gray-500">{{ __('Your note') }}:</span>
                                            {{ $request->landlord_note }}
                                        </p>
                                    @endif
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-3 rounded-full font-semibold text-sm text-white bg-[#25D366] hover:bg-[#1eb355] shadow-md shadow-[#25D366]/30 transition">
                                        <svg class="w-5 h-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                                            <path d="M16.04 4c-6.63 0-12 5.36-12 11.97 0 2.11.56 4.17 1.61 5.99L4 28l6.2-1.62a12.06 12.06 0 0 0 5.84 1.5h.01c6.62 0 11.99-5.36 11.99-11.97 0-3.2-1.25-6.2-3.51-8.46A11.93 11.93 0 0 0 16.04 4Zm0 21.87h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.81 1 1.02-3.71-.24-.38a9.86 9.86 0 0 1-1.51-5.23c0-5.51 4.49-9.99 10.01-9.99a9.9 9.9 0 0 1 7.06 2.93 9.87 9.87 0 0 1 2.92 7.03c0 5.51-4.49 9.94-10.04 9.94Zm5.49-7.48c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.96 1.18-.18.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.49-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.46.13-.61.14-.13.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.25-.6-.5-.48-.68-.49h-.58c-.2 0-.53.08-.8.38-.28.3-1.06 1.03-1.06 2.52 0 1.48 1.08 2.91 1.23 3.11.15.2 2.12 3.24 5.14 4.54.72.31 1.28.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.12-.28-.2-.58-.35Z"/>
                                        </svg>
                                        {{ __('Notify tenant on WhatsApp') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $requests->links() }}
        </div>
    @endif
</x-app-layout>
