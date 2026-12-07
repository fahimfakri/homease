@php
    use App\Models\ListingReport;
    use App\Models\Property;
    use App\Models\User;

    $listingsToVerify = Property::where('is_verified', false)->with(['landlord', 'images'])->latest()->take(5)->get();
    $listingsToVerifyCount = Property::where('is_verified', false)->count();
    $verifiedCount = Property::where('is_verified', true)->count();
    $openReports = ListingReport::where('status', ListingReport::STATUSES[0])->with(['property.images', 'reporter'])->latest()->take(5)->get();
    $openReportsCount = ListingReport::where('status', ListingReport::STATUSES[0])->count();
    $totalUsers = User::count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <x-page-heading :name="$user->name" role="Admin"
                        subtitle="{{ __('Keep HomeEase trusted: verify new listings and review tenant reports.') }}" />
    </x-slot>

    <!-- Stat cards -->
    <div class="grid gap-4 sm:gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card icon="shield-check" accent="orange" label="{{ __('Listings awaiting verification') }}" :value="$listingsToVerifyCount" href="{{ route('admin.verifications.index') }}" hint="{{ __('Review now') }}" />
        <x-stat-card icon="check-circle" accent="teal" label="{{ __('Verified listings') }}" :value="$verifiedCount" href="{{ route('properties.index') }}" hint="{{ __('Browse all') }}" />
        <x-stat-card icon="flag" accent="rose" label="{{ __('Open reports') }}" :value="$openReportsCount" href="{{ route('admin.reports.index') }}" hint="{{ __('Handle reports') }}" />
        <x-stat-card icon="users" accent="navy" label="{{ __('Total users') }}" :value="$totalUsers" hint="{{ __('Tenants, landlords and admins') }}" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <!-- Needs your attention -->
        <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
            <div class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-brand-navy flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-50 text-brand-orange">
                        <x-icon name="shield-check" class="w-5 h-5" />
                    </span>
                    {{ __('Needs your attention') }}
                </h2>
                <a href="{{ route('admin.verifications.index') }}" class="text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                    {{ __('View all') }} &rarr;
                </a>
            </div>

            @if ($listingsToVerify->isEmpty())
                <x-empty-state icon="check-circle" title="{{ __('All caught up') }}" message="{{ __('No listings are waiting for verification.') }}" />
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($listingsToVerify as $property)
                        <li class="flex items-center gap-4 px-5 sm:px-6 py-4 hover:bg-slate-50/60 transition">
                            <div class="w-14 h-14 rounded-xl overflow-hidden bg-gradient-to-br from-teal-100 to-teal-50 shrink-0">
                                @if ($image = $property->firstImage())
                                    <img src="{{ $image->url() }}" alt="{{ $property->title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-brand-teal/50">
                                        <x-icon name="photo" class="w-6 h-6" />
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-brand-navy truncate">{{ $property->title }}</p>
                                <p class="mt-0.5 text-sm text-gray-500 truncate">
                                    {{ $property->landlord->name }} · {{ __('RM :amount', ['amount' => number_format((float) $property->price_per_month, 0)]) }} · {{ $property->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <a href="{{ route('admin.verifications.index') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-teal text-white text-sm font-semibold hover:bg-brand-teal-dark transition shrink-0">
                                {{ __('Review') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Latest reports -->
        <section class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
            <div class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-brand-navy flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-rose-50 text-rose-500">
                        <x-icon name="flag" class="w-5 h-5" />
                    </span>
                    {{ __('Latest reports') }}
                </h2>
                <a href="{{ route('admin.reports.index') }}" class="text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                    {{ __('View all') }} &rarr;
                </a>
            </div>

            @if ($openReports->isEmpty())
                <x-empty-state icon="check-circle" title="{{ __('No open reports') }}" message="{{ __('All reports have been reviewed.') }}" />
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($openReports as $report)
                        <li class="flex items-center gap-4 px-5 sm:px-6 py-4 hover:bg-slate-50/60 transition">
                            <div class="w-14 h-14 rounded-xl overflow-hidden bg-gradient-to-br from-orange-100 to-orange-50 shrink-0">
                                @if ($image = $report->property->firstImage())
                                    <img src="{{ $image->url() }}" alt="{{ $report->property->title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-brand-orange/50">
                                        <x-icon name="photo" class="w-6 h-6" />
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-brand-navy truncate">{{ $report->property->title }}</p>
                                <p class="mt-0.5 text-sm text-gray-500 truncate">
                                    {{ __(ucfirst($report->reason)) }} · {{ $report->reporter->name }} · {{ $report->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <x-status-badge status="open" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-app-layout>
