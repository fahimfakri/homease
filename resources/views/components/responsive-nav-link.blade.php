@props(['active', 'icon' => null, 'badge' => null])

@php
    $classes = ($active ?? false)
        ? 'flex items-center gap-3 w-full ps-3 pe-4 py-2.5 rounded-xl text-start text-sm font-semibold text-brand-teal bg-teal-50 focus:outline-none focus:text-brand-teal-dark focus:bg-teal-100 transition duration-150 ease-in-out'
        : 'flex items-center gap-3 w-full ps-3 pe-4 py-2.5 rounded-xl text-start text-sm font-medium text-gray-600 hover:text-brand-navy hover:bg-gray-50 focus:outline-none focus:text-brand-navy focus:bg-gray-50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="w-5 h-5 shrink-0" />
    @endif
    <span class="flex-1">{{ $slot }}</span>
    @if ($badge !== null && (int) $badge > 0)
        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-brand-orange text-white text-[11px] font-bold shadow-sm">
            {{ (int) $badge > 99 ? '99+' : (int) $badge }}
        </span>
    @endif
</a>
