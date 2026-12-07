@php
    $isEdit = $property->exists;
@endphp

<x-app-layout>
    <x-slot name="header">
        <x-page-heading :title="$isEdit ? __('Edit Listing') : __('Add Listing')"
                        :subtitle="$isEdit ? __('Update your listing details.') : __('Tell tenants about your place — it will be reviewed before going live.')" >
            <x-slot name="actions">
                <a href="{{ route('landlord.properties.index') }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-full text-sm font-semibold text-white/90 border border-white/25 hover:bg-white/10 transition">
                    <x-icon name="chevron-right" class="w-4 h-4 rotate-180" />
                    {{ __('Back to my listings') }}
                </a>
            </x-slot>
        </x-page-heading>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <x-auth-session-status :status="session('status')" />

        <form method="POST" enctype="multipart/form-data"
              action="{{ $isEdit ? route('landlord.properties.update', $property) : route('landlord.properties.store') }}"
              class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="flex items-start gap-3 rounded-2xl bg-rose-50 border border-rose-100 p-4 sm:p-5 shadow-sm">
                    <x-icon name="warning" class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" />
                    <div>
                        <p class="text-sm font-bold text-rose-700">{{ __('There was a problem with your submission.') }}</p>
                        <ul class="mt-2 text-sm text-rose-600 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Basic info -->
            <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 p-5 sm:p-7">
                <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-50 text-brand-teal shrink-0">
                        <x-icon name="home" class="w-5 h-5" />
                    </span>
                    {{ __('Basic info') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('Tell tenants about your place.') }}</p>

                <div class="mt-6 space-y-5">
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
                </div>
            </section>

            <!-- Location -->
            <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 p-5 sm:p-7">
                <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-50 text-brand-teal shrink-0">
                        <x-icon name="map-pin" class="w-5 h-5" />
                    </span>
                    {{ __('Location') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('Do not include your exact unit number — tenants only need the area.') }}</p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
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
            </section>

            <!-- Price & availability -->
            <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 p-5 sm:p-7">
                <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-50 text-brand-teal shrink-0">
                        <x-icon name="currency" class="w-5 h-5" />
                    </span>
                    {{ __('Price & availability') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('Monthly rent in RM and when tenants can move in.') }}</p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="price_per_month" :value="__('Rent per month (RM)')" />
                        <x-text-input id="price_per_month" class="block mt-1 w-full" type="number" name="price_per_month"
                                      :value="old('price_per_month', $property->price_per_month)" required min="0" step="0.01" />
                        <x-input-error :messages="$errors->get('price_per_month')" class="mt-2" />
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
            </section>

            <!-- Rooms & facilities -->
            <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 p-5 sm:p-7">
                <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-50 text-brand-teal shrink-0">
                        <x-icon name="bed" class="w-5 h-5" />
                    </span>
                    {{ __('Rooms & facilities') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('Layout and furnishing details.') }}</p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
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
                </div>
            </section>

            <!-- Photos -->
            <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 p-5 sm:p-7">
                <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-50 text-brand-teal shrink-0">
                        <x-icon name="camera" class="w-5 h-5" />
                    </span>
                    {{ __('Photos') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Up to :max photos (JPG, PNG or WebP, max 10 MB each).', ['max' => \App\Http\Controllers\Landlord\PropertyController::MAX_PHOTOS]) }}
                </p>

                @if ($isEdit && $property->images->isNotEmpty())
                    <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach ($property->images as $image)
                            <div class="relative group rounded-xl overflow-hidden border border-gray-100">
                                <img src="{{ $image->url() }}" alt="{{ $property->title }}" class="w-full h-28 object-cover">
                                {{-- The delete button targets a form declared AFTER the main form:
                                     HTML forbids nested forms, which would close the main form here
                                     and orphan the Save button. --}}
                                <button type="submit" form="delete-photo-{{ $image->id }}"
                                        onclick="return confirm('{{ __('Delete this photo?') }}');"
                                        class="absolute top-2 end-2 inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/90 text-rose-600 hover:bg-white shadow">
                                    <x-icon name="x" class="w-4 h-4" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Drop-zone look; the real file input stays functional and covers the zone.
                     Previews are client-side only (URL.createObjectURL); the input
                     name/photos[] is untouched so the submit works as before. --}}
                <div x-data="{
                        previews: [],
                        maxPhotos: @js(\App\Http\Controllers\Landlord\PropertyController::MAX_PHOTOS),
                        maxKb: @js(\App\Http\Controllers\Landlord\PropertyController::MAX_PHOTO_KB),
                        onPick(event) {
                            this.revoke();
                            this.previews = Array.from(event.target.files || []).map(file => {
                                let url = '';
                                try { url = URL.createObjectURL(file); } catch (e) { url = ''; }
                                return { name: file.name, size: file.size, url: url };
                            });
                        },
                        revoke() {
                            this.previews.forEach(preview => preview.url && URL.revokeObjectURL(preview.url));
                        },
                        destroy() {
                            this.revoke();
                        },
                        formatSize(bytes) {
                            if (bytes >= 1024 * 1024) {
                                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
                            }
                            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
                        },
                     }"
                     class="mt-6">
                    <label for="photos" class="block cursor-pointer">
                        <span class="block rounded-2xl border-2 border-dashed border-brand-teal/40 bg-teal-50/40 px-6 py-10 text-center hover:border-brand-teal hover:bg-teal-50/70 transition">
                            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-white text-brand-teal shadow-sm">
                                <x-icon name="camera" class="w-6 h-6" />
                            </span>
                            <span class="block mt-4 text-sm font-bold text-brand-navy">
                                {{ $isEdit ? __('Add more photos') : __('Upload photos') }}
                            </span>
                            <span class="block mt-1 text-xs text-gray-500">
                                {{ __('Drag & drop or click to choose files') }}
                            </span>
                        </span>
                        <input id="photos" type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp" class="sr-only"
                               x-on:change="onPick($event)" />
                    </label>

                    <template x-if="previews.length > 0">
                        <div>
                            <p class="mt-4 text-sm font-semibold text-brand-navy" x-text="previews.length + (previews.length === 1 ? ' photo selected' : ' photos selected')"></p>

                            <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-4">
                                <template x-for="(preview, index) in previews" :key="index">
                                    <div class="rounded-xl overflow-hidden border bg-white"
                                         :class="preview.size > maxKb * 1024 ? 'border-rose-300 ring-1 ring-rose-300' : 'border-gray-100'">
                                        <div class="h-28 bg-gray-100 flex items-center justify-center overflow-hidden">
                                            <template x-if="preview.url">
                                                <img :src="preview.url" :alt="preview.name" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!preview.url">
                                                <span class="text-xs text-gray-400">{{ __('Preview unavailable') }}</span>
                                            </template>
                                        </div>
                                        <p class="px-2 pt-1.5 text-xs font-medium text-gray-700 truncate" x-text="preview.name"></p>
                                        <p class="px-2 pb-2 text-xs" 
                                           :class="preview.size > maxKb * 1024 ? 'text-rose-600 font-semibold' : 'text-gray-400'"
                                           x-text="formatSize(preview.size)"></p>
                                    </div>
                                </template>
                            </div>

                            <template x-if="previews.some(preview => preview.size > maxKb * 1024)">
                                <p class="mt-3 flex items-start gap-2.5 rounded-xl bg-rose-50 border border-rose-100 p-4 text-sm font-semibold text-rose-700">
                                    <x-icon name="warning" class="w-4 h-4 shrink-0 mt-0.5" />
                                    {{ __('Photos over 10 MB could not be uploaded. Please choose smaller photos.') }}
                                </p>
                            </template>

                            <template x-if="previews.length > maxPhotos">
                                <p class="mt-3 flex items-start gap-2.5 rounded-xl bg-rose-50 border border-rose-100 p-4 text-sm font-semibold text-rose-700">
                                    <x-icon name="warning" class="w-4 h-4 shrink-0 mt-0.5" />
                                    <span x-text="'You can only upload up to ' + maxPhotos + ' photos. Only the first ' + maxPhotos + ' will be saved.'"></span>
                                </p>
                            </template>
                        </div>
                    </template>
                </div>
                <x-input-error :messages="$errors->get('photos') + $errors->get('photos.*')" class="mt-2" />

                @if ($isEdit && $property->is_verified)
                    <p class="mt-5 flex items-start gap-2.5 rounded-xl bg-orange-50 border border-orange-100 p-4 text-sm text-brand-orange-dark">
                        <x-icon name="warning" class="w-4.5 h-4.5 w-[18px] h-[18px] shrink-0 mt-0.5" />
                        {{ __('This listing is verified. Changing the title, rent, type or location will send it back for verification.') }}
                    </p>
                @endif
            </section>

            <!-- Submit -->
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-4">
                <a href="{{ route('landlord.properties.index') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full text-sm font-semibold text-gray-600 bg-white border border-gray-200 hover:border-gray-300 hover:text-brand-navy transition">
                    {{ __('Back to my listings') }}
                </a>

                <x-primary-button class="justify-center px-8 py-3.5 min-h-[44px]">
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
</x-app-layout>
