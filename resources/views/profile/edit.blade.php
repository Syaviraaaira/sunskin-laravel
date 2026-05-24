<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-outfit font-bold text-2xl text-neutral-900 leading-tight">
                {{ __('Profile Settings') }}
            </h2>
            <p class="mt-1 text-sm text-neutral-500">Manage your account settings and preferences.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="p-6 sm:p-8 bg-white border border-neutral-100 shadow-sm rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-white border border-neutral-100 shadow-sm rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-red-50/50 border border-red-100 shadow-sm rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
