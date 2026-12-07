<x-guest-layout>
    <div class="mb-6 flex items-center gap-3">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-teal-50 text-brand-teal shrink-0">
            <x-icon name="sparkles" class="w-5 h-5" />
        </span>
        <div>
            <h1 class="text-2xl font-extrabold text-brand-navy">{{ __('Create your account') }}</h1>
            <p class="mt-0.5 text-sm text-gray-500">{{ __('Join HomeEase to find or list a place in Malaysia.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Aisyah Rahman" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div>
            <x-input-label for="phone" :value="__('Mobile number (WhatsApp)')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" required inputmode="tel" autocomplete="tel" placeholder="012-345 6789" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            <p class="mt-1 text-xs text-gray-500">{{ __('Malaysian mobile number, used later for WhatsApp contact.') }}</p>
        </div>

        <!-- Role -->
        <div>
            <x-input-label :value="__('I am registering as')" />
            <div class="mt-2 grid grid-cols-1 gap-3" x-data="{ role: @js(old('role', 'tenant')) }">
                <label class="relative flex items-start gap-3 p-4 border rounded-xl cursor-pointer transition"
                       :class="role === 'tenant' ? 'border-brand-teal bg-teal-50 ring-1 ring-brand-teal' : 'border-gray-200 hover:border-gray-300'">
                    <input type="radio" name="role" value="tenant" class="mt-1 focus:ring-brand-teal text-brand-teal" x-model="role" @checked(old('role', 'tenant') === 'tenant')>
                    <span>
                        <span class="block font-semibold text-brand-navy">{{ __("I'm looking for a place (Tenant)") }}</span>
                        <span class="block text-sm text-gray-500 mt-0.5">{{ __('Browse verified rooms and houses for rent.') }}</span>
                    </span>
                </label>

                <label class="relative flex items-start gap-3 p-4 border rounded-xl cursor-pointer transition"
                       :class="role === 'landlord' ? 'border-brand-teal bg-teal-50 ring-1 ring-brand-teal' : 'border-gray-200 hover:border-gray-300'">
                    <input type="radio" name="role" value="landlord" class="mt-1 focus:ring-brand-teal text-brand-teal" x-model="role" @checked(old('role') === 'landlord')>
                    <span>
                        <span class="block font-semibold text-brand-navy">{{ __("I'm renting out a place (Landlord)") }}</span>
                        <span class="block text-sm text-gray-500 mt-0.5">{{ __('List your room, house or apartment for tenants.') }}</span>
                    </span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-6">
            <a class="text-sm text-brand-teal hover:text-brand-teal-dark font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-teal/50" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
