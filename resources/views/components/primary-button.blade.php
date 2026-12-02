<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-brand-orange border border-transparent rounded-lg font-semibold text-sm text-white tracking-wide hover:bg-brand-orange-dark focus:bg-brand-orange-dark active:bg-brand-orange-dark focus:outline-none focus:ring-2 focus:ring-brand-orange/50 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
