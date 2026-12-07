<x-app-layout>
    <x-slot name="header">
        <x-page-heading title="{{ __('Listing Reports') }}"
                        subtitle="{{ __('Reports from tenants about suspicious or outdated listings.') }}" />
    </x-slot>

    <x-auth-session-status :status="session('status')" />

    @if ($reports->isEmpty())
        <x-empty-state icon="check-circle" title="{{ __('No open reports') }}"
                       message="{{ __('All reports have been reviewed.') }}" />
    @else
        <div class="grid gap-6">
            @foreach ($reports as $report)
                <div class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
                    <div class="flex flex-col sm:flex-row">
                        <!-- Listing thumbnail -->
                        <div class="sm:w-48 h-40 sm:h-auto bg-slate-50 shrink-0 border-b sm:border-b-0 sm:border-e border-gray-100">
                            <a href="{{ route('properties.show', $report->property) }}" class="block w-full h-full">
                                @if ($image = $report->property->firstImage())
                                    <img src="{{ $image->url() }}" alt="{{ $report->property->title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-brand-teal/40">
                                        <x-icon name="photo" class="w-10 h-10" />
                                    </div>
                                @endif
                            </a>
                        </div>

                        <div class="flex-1 p-5 sm:p-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-status-badge status="open" />
                                <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-600 px-3 py-1 font-semibold text-xs uppercase tracking-wider border border-slate-200">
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
                                <div class="mt-3 flex items-start gap-2.5 rounded-xl bg-slate-50 border border-gray-100 px-4 py-3 text-sm text-gray-600">
                                    <x-icon name="chat" class="w-4 h-4 mt-0.5 text-gray-400 shrink-0" />
                                    <span>{{ $report->details }}</span>
                                </div>
                            @endif

                            <p class="mt-3 text-sm text-gray-500 flex items-center gap-1.5">
                                <x-icon name="users" class="w-4 h-4 text-gray-400 shrink-0" />
                                {{ __('Reported by :name on :date', [
                                    'name' => $report->reporter->name,
                                    'date' => $report->created_at->format('d M Y'),
                                ]) }}
                            </p>

                            <div class="mt-5 flex flex-wrap items-center gap-3">
                                <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full bg-brand-teal text-white text-sm font-bold shadow-md shadow-brand-teal/25 hover:bg-brand-teal-dark hover:-translate-y-0.5 transition">
                                        <x-icon name="check" class="w-4 h-4" />
                                        {{ __('Mark resolved') }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.reports.unverify', $report) }}"
                                      onsubmit="return confirm('{{ __('Unverify this listing? It will disappear from search until it is re-verified.') }}');">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full border border-rose-200 text-rose-600 text-sm font-bold hover:bg-rose-50 transition">
                                        <x-icon name="x" class="w-4 h-4" />
                                        {{ __('Unverify listing') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
