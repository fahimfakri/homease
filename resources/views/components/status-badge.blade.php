@props(['status'])

@php
    // Shared pill colours: pending=amber, accepted/verified=green, rejected=rose,
    // open report=orange, resolved=slate, everything else neutral.
    $map = [
        'pending' => ['label' => __('Pending'), 'classes' => 'bg-amber-50 text-amber-700 border border-amber-200'],
        'accepted' => ['label' => __('Accepted'), 'classes' => 'bg-emerald-50 text-emerald-700 border border-emerald-200'],
        'verified' => ['label' => __('Verified'), 'classes' => 'bg-emerald-50 text-emerald-700 border border-emerald-200'],
        'rejected' => ['label' => __('Rejected'), 'classes' => 'bg-rose-50 text-rose-600 border border-rose-200'],
        'cancelled' => ['label' => __('Cancelled'), 'classes' => 'bg-slate-100 text-slate-500 border border-slate-200'],
        'open' => ['label' => __('Open'), 'classes' => 'bg-orange-50 text-brand-orange border border-orange-200'],
        'resolved' => ['label' => __('Resolved'), 'classes' => 'bg-slate-100 text-slate-500 border border-slate-200'],
    ];
    $badge = $map[$status] ?? ['label' => __(ucfirst((string) $status)), 'classes' => 'bg-slate-100 text-slate-500 border border-slate-200'];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full {{ $badge['classes'] }} px-3 py-1 font-semibold text-xs uppercase tracking-wider shrink-0">
    @if (in_array($status, ['accepted', 'verified'], true))
        <x-icon name="check" class="w-3.5 h-3.5" />
    @elseif ($status === 'pending')
        <x-icon name="clock" class="w-3.5 h-3.5" />
    @elseif ($status === 'rejected')
        <x-icon name="x" class="w-3.5 h-3.5" />
    @endif
    {{ $badge['label'] }}
</span>
