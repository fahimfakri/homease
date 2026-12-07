@props(['active', 'icon' => null, 'badge' => null])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-semibold text-white bg-brand-teal shadow-sm shadow-brand-teal/30 focus:outline-none focus:ring-2 focus:ring-white/50 transition duration-150 ease-in-out'
        : 'inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium text-white/80 hover:text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="w-4.5 h-4.5 w-[18px] h-[18px] shrink-0" />
    @endif
    {{ $slot }}
    @if ($badge !== null && (int) $badge > 0)
        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-brand-orange text-white text-[11px] font-bold shadow-sm">
            {{ (int) $badge > 99 ? '99+' : (int) $badge }}
        </span>
    @endif
</a>
