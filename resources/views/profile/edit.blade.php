<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Account // Profile</p>
            <h2 class="mt-2 text-2xl font-extrabold uppercase tracking-tight text-white">
                {{ __('Profile Settings') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 bg-[#0E1012] border border-[#1F2428]">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-[#0E1012] border border-[#1F2428]">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-[#0E1012] border border-[#1F2428]">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
