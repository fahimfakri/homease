@php
    $filterParams = array_filter([
        'location' => $filters['location'] !== '' ? $filters['location'] : null,
        'type' => $filters['type'] !== '' ? $filters['type'] : null,
        'max_rent' => $filters['maxRent'] !== null ? (string) $filters['maxRent'] : null,
        'gender' => $filters['gender'] !== '' ? $filters['gender'] : null,
    ], fn ($value) => $value !== null);

    // Toggle one filter param while keeping the rest (and a non-default sort) intact.
    $urlWithParams = function (array $params) use ($filterParams, $sort): string {
        $params = array_merge($filterParams, $sort !== 'newest' ? ['sort' => $sort] : [], $params);

        return route('properties.index', array_filter($params, fn ($value) => $value !== null && $value !== ''));
    };

    $chip = function (string $label, string $param, string $value) use ($urlWithParams, $filterParams) {
        $active = ($filterParams[$param] ?? null) === $value;

        return [
            'label' => $label,
            'active' => $active,
            'url' => $active ? $urlWithParams([$param => null]) : $urlWithParams([$param => $value]),
        ];
    };

    $quickChips = [
        $chip(__('Rooms'), 'type', 'room'),
        $chip(__('Houses'), 'type', 'house'),
        $chip(__('Apartments'), 'type', 'apartment'),
        $chip(__('Under RM 600'), 'max_rent', '600'),
        $chip(__('Near USIM'), 'location', 'Nilai'),
        $chip(__('Female only'), 'gender', 'female only'),
    ];

    $maxRentLabel = $filters['maxRent'] !== null
        ? __('Under RM :amount', ['amount' => rtrim(rtrim(number_format($filters['maxRent'], 2, '.', ''), '0'), '.')])
        : null;

    $activeFilterChips = array_values(array_filter([
        $filters['location'] !== '' ? ['label' => $filters['location'], 'url' => $urlWithParams(['location' => null])] : null,
        $filters['type'] !== '' ? ['label' => ucfirst($filters['type']), 'url' => $urlWithParams(['type' => null])] : null,
        $maxRentLabel !== null ? ['label' => $maxRentLabel, 'url' => $urlWithParams(['max_rent' => null])] : null,
        $filters['gender'] !== '' ? ['label' => ucfirst($filters['gender']), 'url' => $urlWithParams(['gender' => null])] : null,
    ]));
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="pb-12 sm:pb-14">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur border border-white/20 px-4 py-1.5 font-semibold text-xs text-white uppercase tracking-wider">
                <x-icon name="shield-check" class="w-3.5 h-3.5" />
                {{ __('Every listing is admin-verified') }}
            </span>
            <h1 class="mt-3 font-extrabold text-2xl sm:text-3xl text-white leading-tight tracking-tight">
                {{ __('Find your next home') }}
            </h1>
            <p class="mt-2 text-sm sm:text-base text-white/80">
                {{ trans_choice('{1}:count verified home across Malaysia, all checked by HomeEase|[2,*]:count verified homes across Malaysia, all checked by HomeEase', $verifiedListingsCount, ['count' => number_format($verifiedListingsCount)]) }}
            </p>
        </div>
    </x-slot>

    <div class="pb-8 sm:pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search card overlapping the banner -->
            <div class="relative z-10 -mt-20 sm:-mt-24 bg-white rounded-2xl shadow-xl shadow-brand-navy/15 border border-gray-100 p-4 sm:p-6 lg:p-8">
                @include('properties.partials.search-form', ['idPrefix' => 'search', 'horizontal' => true, 'wideLocation' => true, 'showReset' => true, 'resetAsLink' => true])

                <!-- Quick filter chips -->
                <div class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap gap-2">
                    @foreach ($quickChips as $quickChip)
                        <a href="{{ $quickChip['url'] }}"
                           @class([
                               'inline-flex items-center gap-1.5 min-h-[36px] px-4 py-1.5 rounded-full text-sm font-semibold border transition',
                               'border-brand-teal bg-brand-teal text-white shadow-sm shadow-brand-teal/30' => $quickChip['active'],
                               'border-brand-teal/40 text-brand-teal bg-white hover:bg-teal-50' => ! $quickChip['active'],
                           ])
                           aria-pressed="{{ $quickChip['active'] ? 'true' : 'false' }}">
                            @if ($quickChip['active'])
                                <x-icon name="check" class="w-4 h-4" />
                            @endif
                            {{ $quickChip['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Results summary + active filter chips + sort -->
            <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-sm font-bold text-brand-navy">
                        @if ($properties->isEmpty())
                            {{ __('No homes found') }}
                        @else
                            {{ __('Showing :from–:to of :total homes', [
                                'from' => $properties->firstItem(),
                                'to' => $properties->lastItem(),
                                'total' => $properties->total(),
                            ]) }}
                        @endif
                    </p>

                    @foreach ($activeFilterChips as $activeChip)
                        <a href="{{ $activeChip['url'] }}"
                           class="inline-flex items-center gap-1 min-h-[28px] px-3 py-1 rounded-full bg-teal-50 border border-brand-teal/30 text-xs font-semibold text-brand-teal hover:bg-teal-100 hover:text-brand-teal-dark transition"
                           title="{{ __('Remove filter') }}">
                            {{ $activeChip['label'] }}
                            <x-icon name="x" class="w-3.5 h-3.5" />
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('properties.index') }}" class="flex items-center gap-3">
                    @if ($filters['location'] !== '')
                        <input type="hidden" name="location" value="{{ $filters['location'] }}">
                    @endif
                    @if ($filters['type'] !== '')
                        <input type="hidden" name="type" value="{{ $filters['type'] }}">
                    @endif
                    @if ($filters['maxRent'] !== null)
                        <input type="hidden" name="max_rent" value="{{ $filters['maxRent'] }}">
                    @endif
                    @if ($filters['gender'] !== '')
                        <input type="hidden" name="gender" value="{{ $filters['gender'] }}">
                    @endif

                    <label for="sort" class="text-sm font-semibold text-brand-navy whitespace-nowrap">
                        {{ __('Sort by') }}
                    </label>
                    <select id="sort" name="sort" onchange="this.form.submit()"
                            class="block w-full sm:w-auto rounded-xl border-gray-300 focus:border-brand-teal focus:ring focus:ring-brand-teal/20 h-11">
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- Results -->
            @if ($properties->isEmpty())
                <div class="mt-6">
                    <x-empty-state icon="search" :title="__('No homes match your search')" :message="__('Try a different location, a higher rent budget or a broader property type.')">
                        <x-slot name="action">
                            <a href="{{ route('properties.index') }}"
                               class="inline-flex items-center min-h-[44px] px-6 py-3 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                                {{ __('Clear filters') }}
                            </a>
                        </x-slot>
                    </x-empty-state>
                </div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($properties as $property)
                        <x-property-card :property="$property" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $properties->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
