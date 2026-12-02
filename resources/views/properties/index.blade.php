<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ __('Find a home') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search form -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                @include('properties.partials.search-form', ['idPrefix' => 'search', 'showReset' => true])
            </div>

            <!-- Results summary + sort -->
            <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-sm text-gray-600">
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
                <div class="mt-6 bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                    <div class="p-8 sm:p-12 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('No homes match your search') }}</h3>
                        <p class="mt-1 text-sm text-gray-500 max-w-md mx-auto">
                            {{ __('Try a different location, a higher rent budget or a broader property type.') }}
                        </p>
                        <a href="{{ route('properties.index') }}"
                           class="mt-6 inline-flex items-center min-h-[44px] px-6 py-3 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                            {{ __('Clear filters') }}
                        </a>
                    </div>
                </div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($properties as $property)
                        @include('properties.partials.card', ['property' => $property])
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
