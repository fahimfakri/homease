@php
    $user = auth()->user();
@endphp

<x-app-layout>
    <x-slot name="header">
        <x-page-heading :name="$user->name" role="{{ __(ucfirst($user->role)) }}"
                        subtitle="{{ __('Manage your account details and password.') }}" />
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
            <div class="p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
            <div class="p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-md shadow-gray-200/60 rounded-2xl border border-gray-100">
            <div class="p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
