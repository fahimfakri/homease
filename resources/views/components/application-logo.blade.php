@props([
    'variant' => 'dark',
])

<img
    src="{{ asset($variant === 'light' ? 'images/brand/homease-logo-light.png' : 'images/brand/homease-logo.png') }}"
    alt="HomeEase"
    class="h-9 sm:h-10 w-auto {{ $attributes->get('class') }}"
    {{ $attributes->except('class') }}
>
