<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-brand-orange border border-transparent rounded-xl font-semibold text-sm text-white tracking-wide shadow-lg shadow-brand-orange/25 hover:bg-brand-orange-dark hover:shadow-xl hover:-translate-y-0.5 focus:bg-brand-orange-dark active:bg-brand-orange-dark focus:outline-none focus:ring-2 focus:ring-brand-orange/50 focus:ring-offset-2 transition duration-200']) }}>
    {{ $slot }}
</button>
