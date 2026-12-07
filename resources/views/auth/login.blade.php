<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 flex items-center gap-3">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-teal-50 text-brand-teal shrink-0">
            <x-icon name="key" class="w-5 h-5" />
        </span>
        <div>
            <h1 class="text-2xl font-extrabold text-brand-navy">{{ __('Welcome back') }}</h1>
            <p class="mt-0.5 text-sm text-gray-500">{{ __('Sign in to your HomeEase account.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand-teal focus:ring-brand-teal/50" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-brand-teal hover:text-brand-teal-dark font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-teal/50" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center mt-2">
            {{ __('Log in') }}
        </x-primary-button>

        <p class="text-center text-sm text-gray-500 mt-2">
            {{ __('New to HomeEase?') }}
            <a class="text-brand-teal hover:text-brand-teal-dark font-semibold" href="{{ route('register') }}">{{ __('Create an account') }}</a>
        </p>
    </form>
</x-guest-layout>
