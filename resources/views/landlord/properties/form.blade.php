@php
    $isEdit = $property->exists;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ $isEdit ? __('Edit Listing') : __('Add Listing') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-auth-session-status :status="session('status')" />

            <form method="POST" enctype="multipart/form-data"
                  action="{{ $isEdit ? route('landlord.properties.update', $property) : route('landlord.properties.store') }}"
                  class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 sm:p-8 space-y-8">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-100 p-4">
                        <p class="text-sm font-semibold text-red-700">{{ __('There was a problem with your submission.') }}</p>
                        <ul class="mt-2 text-sm text-red-600 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h3 class="text-lg font-bold text-brand-navy">{{ __('Listing details') }}</h3>
                    <p class="mt-0.5 text-sm text-gray-500">{{ __('Tell tenants about your place.') }}</p>

                    <div class="mt-5 space-y-5">
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                                          :value="old('title', $property->title)" required
                                          placeholder="{{ __('e.g. Cozy room near KLCC LRT') }}" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="5" required
                                      class="block mt-1 w-full border-gray-300 focus:border-brand-teal focus:ring-brand-teal rounded-xl shadow-sm placeholder-gray-400"
                                      placeholder="{{ __('Describe the place, what is included, house rules...') }}">{{ old('description', $property->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label :value="__('Property type')" />
                            <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @foreach (\App\Models\Property::TYPES as $type)
                                    <label class="flex items-center justify-center gap-2 p-3 border rounded-xl cursor-pointer text-sm font-semibold text-brand-navy transition
                                                  {{ old('type', $property->type) === $type ? 'border-brand-teal bg-teal-50 ring-1 ring-brand-teal' : 'border-gray-200 hover:border-gray-300' }}">
                                        <input type="radio" name="type" value="{{ $type }}" class="focus:ring-brand-teal text-brand-teal" @checked(old('type', $property->type) === $type)>
                                        {{ __(ucfirst($type)) }}
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="price_per_month" :value="__('Rent per month (RM)')" />
                            <x-text-input id="price_per_month" class="block mt-1 w-full" type="number" name="price_per_month"
                                          :value="old('price_per_month', $property->price_per_month)" required min="0" step="0.01" />
                            <x-input-error :messages="$errors->get('price_per_month')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-8">
                    <h3 class="text-lg font-bold text-brand-navy">{{ __('Location') }}</h3>
                    <p class="mt-0.5 text-sm text-gray-500">{{ __('Do not include your exact unit number — tenants only need the area.') }}</p>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="state" :value="__('State')" />
                            <x-text-input id="state" class="block mt-1 w-full" type="text" name="state"
                                          :value="old('state', $property->state)" required
                                          placeholder="{{ __('e.g. Selangor') }}" />
                            <x-input-error :messages="$errors->get('state')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="city" :value="__('City')" />
                            <x-text-input id="city" class="block mt-1 w-full" type="text" name="city"
                                          :value="old('city', $property->city)" required
                                          placeholder="{{ __('e.g. Petaling Jaya') }}" />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-5">
                        <x-input-label for="area" :value="__('Area / Address')" />
                        <x-text-input id="area" class="block mt-1 w-full" type="text" name="area"
                                      :value="old('area', $property->area)" required
                                      placeholder="{{ __('e.g. SS2, near the market') }}" />
                        <x-input-error :messages="$errors->get('area')" class="mt-2" />
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-8">
                    <h3 class="text-lg font-bold text-brand-navy">{{ __('Property specifics') }}</h3>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="bedrooms" :value="__('Bedrooms')" />
                            <x-text-input id="bedrooms" class="block mt-1 w-full" type="number" name="bedrooms"
                                          :value="old('bedrooms', $property->bedrooms ?? 1)" required min="0" max="20" />
                            <x-input-error :messages="$errors->get('bedrooms')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="bathrooms" :value="__('Bathrooms')" />
                            <x-text-input id="bathrooms" class="block mt-1 w-full" type="number" name="bathrooms"
                                          :value="old('bathrooms', $property->bathrooms ?? 1)" required min="0" max="20" />
                            <x-input-error :messages="$errors->get('bathrooms')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="furnishing" :value="__('Furnishing')" />
                            <select id="furnishing" name="furnishing"
                                    class="block mt-1 w-full border-gray-300 focus:border-brand-teal focus:ring-brand-teal rounded-xl shadow-sm">
                                @foreach (\App\Models\Property::FURNISHINGS as $furnishing)
                                    <option value="{{ $furnishing }}" @selected(old('furnishing', $property->furnishing ?? 'unfurnished') === $furnishing)>
                                        @if ($furnishing === 'partly')
                                            {{ __('Partly furnished') }}
                                        @else
                                            {{ __(ucfirst($furnishing)) }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('furnishing')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="gender_preference" :value="__('Gender preference')" />
                            <select id="gender_preference" name="gender_preference"
                                    class="block mt-1 w-full border-gray-300 focus:border-brand-teal focus:ring-brand-teal rounded-xl shadow-sm">
                                @foreach (\App\Models\Property::GENDER_PREFERENCES as $gender)
                                    <option value="{{ $gender }}" @selected(old('gender_preference', $property->gender_preference ?? 'any') === $gender)>
                                        {{ $gender === 'any' ? __('Any') : __(ucfirst($gender)) }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('gender_preference')" class="mt-2" />
                            <p class="mt-1 text-xs text-gray-500">{{ __('Relevant for room listings.') }}</p>
                        </div>

                        <div>
                            <x-input-label for="available_from" :value="__('Available from')" />
                            <x-text-input id="available_from" class="block mt-1 w-full" type="date" name="available_from"
                                          :value="old('available_from', $property->available_from?->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('available_from')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                    class="block mt-1 w-full border-gray-300 focus:border-brand-teal focus:ring-brand-teal rounded-xl shadow-sm">
                                <option value="available" @selected(old('status', $property->status ?? 'available') === 'available')>{{ __('Available') }}</option>
                                <option value="rented" @selected(old('status', $property->status) === 'rented')>{{ __('Rented') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-8">
                    <h3 class="text-lg font-bold text-brand-navy">{{ __('Photos') }}</h3>
                    <p class="mt-0.5 text-sm text-gray-500">
                        {{ __('Up to :max photos (JPG, PNG or WebP, max 3 MB each).', ['max' => \App\Http\Controllers\Landlord\PropertyController::MAX_PHOTOS]) }}
                    </p>

                    @if ($isEdit && $property->images->isNotEmpty())
                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach ($property->images as $image)
                                <div class="relative group rounded-xl overflow-hidden border border-gray-100">
                                    <img src="{{ Storage::url($image->path) }}" alt="{{ $property->title }}" class="w-full h-28 object-cover">
                                    {{-- The delete button targets a form declared AFTER the main form:
                                         HTML forbids nested forms, which would close the main form here
                                         and orphan the Save button. --}}
                                    <button type="submit" form="delete-photo-{{ $image->id }}"
                                            onclick="return confirm('{{ __('Delete this photo?') }}');"
                                            class="absolute top-2 end-2 inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/90 text-red-600 hover:bg-white shadow">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-5">
                        <x-input-label for="photos" :value="$isEdit ? __('Add more photos') : __('Upload photos')" />
                        <input id="photos" type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp"
                               class="block mt-1 w-full border border-gray-300 rounded-xl shadow-sm
                                      file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold
                                      file:bg-teal-50 file:text-brand-teal hover:file:bg-teal-100 text-sm text-gray-500" />
                        <x-input-error :messages="$errors->get('photos') + $errors->get('photos.*')" class="mt-2" />
                    </div>

                    @if ($isEdit && $property->is_verified)
                        <p class="mt-4 rounded-xl bg-orange-50 border border-orange-100 p-4 text-sm text-brand-orange-dark">
                            {{ __('This listing is verified. Changing the title, rent, type or location will send it back for verification.') }}
                        </p>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-8">
                    <a href="{{ route('landlord.properties.index') }}"
                       class="text-sm font-medium text-gray-500 hover:text-brand-navy rounded-md focus:outline-none focus:ring-2 focus:ring-brand-teal/50">
                        {{ __('Back to my listings') }}
                    </a>

                    <x-primary-button>
                        {{ $isEdit ? __('Save changes') : __('Create listing') }}
                    </x-primary-button>
                </div>
            </form>

            {{-- Photo delete forms, kept OUTSIDE the main form (HTML forbids
                 nesting). The buttons above reference them via the form attr. --}}
            @if ($isEdit)
                @foreach ($property->images as $image)
                    <form id="delete-photo-{{ $image->id }}" method="POST"
                          action="{{ route('landlord.property-images.destroy', $image) }}"
                          class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
