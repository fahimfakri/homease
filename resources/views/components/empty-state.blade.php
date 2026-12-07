@props(['icon' => 'inbox', 'title' => null, 'message' => null])

@isset($slot)
    <div {{ $attributes->merge(['class' => 'bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100']) }}>
        <div class="p-8 sm:p-12 text-center max-w-md mx-auto">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-50 to-teal-100 text-brand-teal">
                <x-icon :name="$icon" class="w-8 h-8" />
            </span>
            @if ($title)
                <h3 class="mt-5 text-lg font-bold text-brand-navy">{{ $title }}</h3>
            @endif
            @if ($message)
                <p class="mt-1.5 text-sm text-gray-500">{{ $message }}</p>
            @endif
            @isset($action)
                <div class="mt-6">
                    {{ $action }}
                </div>
            @endisset
            {{ $slot }}
        </div>
    </div>
@else
    <div class="text-center py-10">
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-teal-50 text-brand-teal">
            <x-icon :name="$icon" class="w-7 h-7" />
        </span>
        @if ($title)
            <h3 class="mt-4 text-base font-bold text-brand-navy">{{ $title }}</h3>
        @endif
        @if ($message)
            <p class="mt-1 text-sm text-gray-500">{{ $message }}</p>
        @endif
        @isset($action)
            <div class="mt-5">
                {{ $action }}
            </div>
        @endisset
    </div>
@endisset
