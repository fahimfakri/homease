@props(['icon' => 'building', 'accent' => 'teal', 'label' => null, 'value' => 0, 'href' => null, 'hint' => null])

@php
    $accents = [
        'teal' => ['icon-bg' => 'bg-teal-50 text-brand-teal', 'value' => 'text-brand-teal', 'hover' => 'hover:border-brand-teal/50'],
        'orange' => ['icon-bg' => 'bg-orange-50 text-brand-orange', 'value' => 'text-brand-orange', 'hover' => 'hover:border-brand-orange/50'],
        'navy' => ['icon-bg' => 'bg-indigo-50 text-brand-navy', 'value' => 'text-brand-navy', 'hover' => 'hover:border-brand-navy/40'],
        'rose' => ['icon-bg' => 'bg-rose-50 text-rose-500', 'value' => 'text-rose-500', 'hover' => 'hover:border-rose-300'],
    ];
    $accent = $accents[$accent] ?? $accents['teal'];
@endphp

<{{ $href ? 'a' : 'div' }} {{ $href ? 'href="'.$href.'"' : '' }}
   class="group relative bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100 p-5 sm:p-6 {{ $href ? $accent['hover'].' hover:shadow-lg transition duration-300' : '' }}">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-semibold text-gray-500 truncate">{{ $label }}</p>
            <p class="mt-2 text-3xl font-extrabold {{ $accent['value'] }}">{{ is_numeric($value) ? number_format((int) $value) : $value }}</p>
        </div>
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl {{ $accent['icon-bg'] }} shrink-0">
            <x-icon :name="$icon" class="w-5.5 h-5.5 w-[22px] h-[22px]" />
        </span>
    </div>

    @isset($hint)
        <p class="mt-3 text-sm font-semibold text-brand-teal group-hover:translate-x-0.5 transition-transform">
            {{ $hint }} <span aria-hidden="true">&rarr;</span>
        </p>
    @endisset
</{{ $href ? 'a' : 'div' }}>
