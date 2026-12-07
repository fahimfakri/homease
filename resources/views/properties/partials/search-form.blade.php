@php
    $oldType = old('type', $filters['type'] ?? '');
    $oldGender = old('gender', $filters['gender'] ?? '');
    $oldLocation = old('location', $filters['location'] ?? '');
    $oldMaxRent = old('max_rent', $filters['maxRent'] ?? '');
    $horizontal = $horizontal ?? false;
    $wideLocation = $wideLocation ?? false;
    $resetAsLink = $resetAsLink ?? false;
    $id = $idPrefix ?? 'search';
@endphp

<form method="GET" action="{{ route('properties.index') }}"
      class="{{ $horizontal ? 'flex flex-col lg:flex-row lg:items-end lg:gap-4' : 'block' }}">
    <!-- Location -->
    <div class="{{ $horizontal ? ($wideLocation ? 'lg:flex-[1.8]' : 'flex-1 lg:max-w-[26%]') : 'lg:col-span-2' }}">
        <label for="{{ $id }}-location" class="block text-xs font-bold uppercase tracking-wider text-brand-navy/70">
            {{ __('Location') }}
        </label>
        <input id="{{ $id }}-location" type="text" name="location"
               value="{{ $oldLocation }}"
               placeholder="{{ __('State, city or area (e.g. Selangor)') }}"
               autocomplete="off"
               class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 placeholder:text-gray-400 h-11">
    </div>

    <!-- Type -->
    <div class="{{ $horizontal ? 'flex-1' : '' }} {{ $horizontal ? '' : 'mt-4 lg:mt-0' }}">
        <label for="{{ $id }}-type" class="block text-xs font-bold uppercase tracking-wider text-brand-navy/70">
            {{ __('Type') }}
        </label>
        <select id="{{ $id }}-type" name="type"
                class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 h-11">
            <option value="">{{ __('Any type') }}</option>
            @foreach (\App\Models\Property::TYPES as $type)
                <option value="{{ $type }}" @selected($oldType === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>

    <!-- Max rent -->
    <div class="{{ $horizontal ? 'flex-1' : '' }} {{ $horizontal ? '' : 'mt-4 lg:mt-0' }}">
        <label for="{{ $id }}-max-rent" class="block text-xs font-bold uppercase tracking-wider text-brand-navy/70">
            {{ __('Max rent (RM)') }}
        </label>
        <input id="{{ $id }}-max-rent" type="number" name="max_rent" min="0" step="50"
               value="{{ $oldMaxRent }}"
               placeholder="{{ __('e.g. 1500') }}"
               class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 placeholder:text-gray-400 h-11">
    </div>

    <!-- Gender preference -->
    <div class="{{ $horizontal ? 'flex-1' : '' }} {{ $horizontal ? '' : 'mt-4 lg:mt-0' }}">
        <label for="{{ $id }}-gender" class="block text-xs font-bold uppercase tracking-wider text-brand-navy/70">
            {{ __('Rooms: gender preference') }}
        </label>
        <select id="{{ $id }}-gender" name="gender"
                class="mt-1.5 block w-full rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 h-11">
            <option value="">{{ __('No filter') }}</option>
            @foreach (\App\Models\Property::GENDER_PREFERENCES as $gender)
                <option value="{{ $gender }}" @selected($oldGender === $gender)>{{ __(ucfirst($gender)) }}</option>
            @endforeach
        </select>
    </div>

    <div class="{{ $horizontal ? 'mt-4 lg:mt-0' : 'mt-5' }} {{ $horizontal ? 'flex gap-3 lg:shrink-0' : 'flex flex-col sm:flex-row items-stretch sm:justify-center gap-3' }}">
        <button type="submit"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-8 py-3 rounded-xl font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark shadow-lg shadow-brand-orange/25 hover:shadow-brand-orange/40 transition">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            {{ __('Search homes') }}
        </button>

        @isset($showReset)
            @if ($resetAsLink)
                <a href="{{ route('properties.index') }}"
                   class="inline-flex items-center text-sm font-semibold text-brand-teal hover:text-brand-teal-dark hover:underline min-h-[44px] px-2 transition">
                    {{ __('Clear filters') }}
                </a>
            @else
                <a href="{{ route('properties.index') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-xl font-semibold text-brand-teal bg-white border border-brand-teal/30 hover:bg-teal-50 transition">
                    {{ __('Clear filters') }}
                </a>
            @endif
        @endisset
    </div>
</form>
