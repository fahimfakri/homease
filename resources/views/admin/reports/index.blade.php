<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ __('Listing Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-auth-session-status :status="session('status')" />

            @if ($reports->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                    <div class="p-6 sm:p-8 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
                            <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ __('No open reports') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('All reports have been reviewed.') }}</p>
                    </div>
                </div>
            @else
                <div class="grid gap-6">
                    @foreach ($reports as $report)
                        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                            <div class="p-5 sm:p-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-3 py-1 font-semibold text-xs text-brand-orange uppercase tracking-wider">
                                        {{ __('Open') }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-gray-50 px-3 py-1 font-semibold text-xs text-gray-500 uppercase tracking-wider">
                                        {{ __(ucfirst($report->reason)) }}
                                    </span>
                                </div>

                                <h3 class="mt-3 text-lg font-bold text-brand-navy">
                                    <a href="{{ route('properties.show', $report->property) }}" class="hover:text-brand-teal transition">
                                        {{ $report->property->title }}
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $report->property->city }}, {{ $report->property->state }} ·
                                    {{ __('RM :amount', ['amount' => number_format((float) $report->property->price_per_month, 0)]) }}
                                </p>

                                @if ($report->details)
                                    <p class="mt-3 rounded-xl bg-gray-50 border border-gray-100 p-4 text-sm text-gray-600">{{ $report->details }}</p>
                                @endif

                                <p class="mt-3 text-sm text-gray-500">
                                    {{ __('Reported by :name on :date', [
                                        'name' => $report->reporter->name,
                                        'date' => $report->created_at->format('d M Y'),
                                    ]) }}
                                </p>

                                <div class="mt-5 flex flex-wrap items-center gap-3">
                                    <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition">
                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            {{ __('Mark resolved') }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.reports.unverify', $report) }}"
                                          onsubmit="return confirm('{{ __('Unverify this listing? It will disappear from search until it is re-verified.') }}');">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                            </svg>
                                            {{ __('Unverify listing') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
