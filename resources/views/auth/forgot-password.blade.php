<x-guest-layout>
    <div class="mb-6 flex items-center gap-3">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-teal-50 text-brand-teal shrink-0">
            <x-icon name="envelope" class="w-5 h-5" />
        </span>
        <div>
            <h1 class="text-2xl font-extrabold text-brand-navy">{{ __('Forgot your password?') }}</h1>
            <p class="mt-0.5 text-sm text-gray-500">{{ __('Let us know your email and we will send you a reset link.') }}</p>
        </div>
    </div>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
