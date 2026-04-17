<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="p-6 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto space-y-8">
            <div class="pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-bold text-slate-800">Pengaturan Profil</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola informasi data diri, email, dan kata sandi Anda.</p>
            </div>

            {{-- Profile Information Card --}}
            <div class="p-4 sm:p-8 bg-white shadow-sm rounded-2xl border border-slate-200">
                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- Update Password Card --}}
            <div class="p-4 sm:p-8 bg-white shadow-sm rounded-2xl border border-slate-200">
                @include('profile.partials.update-password-form')
            </div>

            {{-- Danger Zone Card --}}
            <div class="p-4 sm:p-8 bg-rose-50 shadow-sm rounded-2xl border border-rose-200">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-owner-layout>
