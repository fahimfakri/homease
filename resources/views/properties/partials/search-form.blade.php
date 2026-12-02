@php
    $oldType = old('type', $filters['type'] ?? '');
    $oldGender = old('gender', $filters['gender'] ?? '');
    $oldLocation = old('location', $filters['location'] ?? '');
    $oldMaxRent = old('max_rent', $filters['maxRent'] ?? '');
@endphp

<form method="GET" action="{{ route('properties.index') }}" class="block">
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-5 lg:items-end">
        <!-- Location -->
        <div class="lg:col-span-2">
            <label for="{{ $idPrefix ?? 'search' }}-location" class="block text-sm font-semibold text-brand-navy">
                {{ __('Location') }}
            </label>
            <input id="{{ $idPrefix ?? 'search' }}-location" type="text" name="location"
                   value="{{ $oldLocation }}"
                   placeholder="{{ __('State, city or area (e.g. Selangor)') }}"
                   autocomplete="off"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 placeholder:text-gray-400 h-11">
        </div>

        <!-- Type -->
        <div>
            <label for="{{ $idPrefix ?? 'search' }}-type" class="block text-sm font-semibold text-brand-navy">
                {{ __('Type') }}
            </label>
            <select id="{{ $idPrefix ?? 'search' }}-type" name="type"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 h-11">
                <option value="">{{ __('Any type') }}</option>
                @foreach (\App\Models\Property::TYPES as $type)
                    <option value="{{ $type }}" @selected($oldType === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Max rent -->
        <div>
            <label for="{{ $idPrefix ?? 'search' }}-max-rent" class="block text-sm font-semibold text-brand-navy">
                {{ __('Max rent (RM)') }}
            </label>
            <input id="{{ $idPrefix ?? 'search' }}-max-rent" type="number" name="max_rent" min="0" step="50"
                   value="{{ $oldMaxRent }}"
                   placeholder="{{ __('e.g. 1500') }}"
                   class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 placeholder:text-gray-400 h-11">
        </div>

        <!-- Gender preference -->
        <div>
            <label for="{{ $idPrefix ?? 'search' }}-gender" class="block text-sm font-semibold text-brand-navy">
                {{ __('Rooms: gender preference') }}
            </label>
            <select id="{{ $idPrefix ?? 'search' }}-gender" name="gender"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 h-11">
                <option value="">{{ __('No filter') }}</option>
                @foreach (\App\Models\Property::GENDER_PREFERENCES as $gender)
                    <option value="{{ $gender }}" @selected($oldGender === $gender)>{{ __(ucfirst($gender)) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-5 flex flex-col sm:flex-row items-stretch sm:justify-center gap-3">
        <button type="submit"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-8 py-3 rounded-full font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            {{ __('Search homes') }}
        </button>

        @isset($showReset)
            <a href="{{ route('properties.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-full font-semibold text-brand-teal bg-white border border-brand-teal/30 hover:bg-teal-50 transition">
                {{ __('Clear filters') }}
            </a>
        @endisset
    </div>
</form>
