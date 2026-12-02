@php
    $badgeClasses = match ($status) {
        'pending' => 'bg-orange-50 text-brand-orange',
        'accepted' => 'bg-teal-50 text-brand-teal',
        'rejected' => 'bg-red-50 text-red-600',
        default => 'bg-gray-100 text-gray-500',
    };
@endphp

<span class="inline-flex items-center rounded-full {{ $badgeClasses }} px-3 py-1 font-semibold text-xs uppercase tracking-wider">
    {{ __(ucfirst($status)) }}
</span>
