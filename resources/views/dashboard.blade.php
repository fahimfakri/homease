<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-navy leading-tight">
            {{ __(ucfirst($roleArea).' Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-teal text-white text-xl font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div>
                            <h1 class="text-2xl font-bold text-brand-navy">{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</h1>
                            <p class="mt-1 text-sm">
                                <span class="inline-flex items-center rounded-full bg-teal-50 px-3 py-1 font-semibold text-xs text-brand-teal uppercase tracking-wider">
                                    {{ __(ucfirst(auth()->user()->role)) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <p class="mt-6 text-gray-600">
                        {{ __('This is your :role area. More features are coming soon.', ['role' => ucfirst($roleArea)]) }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
