@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-brand-teal focus:ring-brand-teal/50 rounded-lg shadow-sm placeholder-gray-400']) }}>
