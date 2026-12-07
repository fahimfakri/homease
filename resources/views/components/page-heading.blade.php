@props(['title' => null, 'subtitle' => null, 'role' => null, 'name' => null])

@php
    // Greeting based on Kuala Lumpur time (the app timezone).
    $hour = now()->hour;
    $greeting = $hour < 12 ? __('Good morning') : ($hour < 18 ? __('Good afternoon') : __('Good evening'));
    $firstName = trim(strtok((string) $name, ' '));
    $isGreeting = filled($name) && $firstName !== '';
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="min-w-0">
        @if ($isGreeting)
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    {{ $greeting }}, {{ $firstName }}
                </h1>
                @if ($role)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur border border-white/25 px-3.5 py-1 font-semibold text-xs text-white uppercase tracking-wider">
                        <x-icon name="sparkles" class="w-3.5 h-3.5" />
                        {{ $role }}
                    </span>
                @endif
            </div>
        @else
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                {{ $title }}
            </h1>
        @endif

        @if ($subtitle)
            <p class="mt-1.5 text-sm sm:text-base text-white/75">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
