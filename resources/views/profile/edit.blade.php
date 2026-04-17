<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Header Profil --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="javascript:history.back()" class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-indigo-600 border border-indigo-700 shadow-md text-white hover:bg-indigo-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight tracking-tight">
                    {{ __('Pengaturan Profil') }}
                </h2>
            </div>
            
            <div class="flex flex-col md:flex-row gap-8">
                {{-- Left Column: Avatar & Overview --}}
                <div class="w-full md:w-1/3">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex flex-col items-center text-center sticky top-8">
                        <div class="relative group mb-4">
                            @if ($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="Avatar" class="h-32 w-32 rounded-full object-cover border-4 border-indigo-50 shadow-md transition-transform duration-300 group-hover:scale-105">
                            @else
                                <div class="h-32 w-32 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500 border-4 border-indigo-100 shadow-md transition-transform duration-300 group-hover:scale-105">
                                    <span class="text-4xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">{{ $user->name }}</h3>
                        <p class="text-sm text-slate-500 mb-4">{{ $user->email }}</p>
                        <span class="inline-flex items-center px-4 py-1 rounded-full text-xs font-bold tracking-wide {{ $user->role === 'owner' ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                            {{ strtoupper($user->role ?? 'PELANGGAN') }}
                        </span>
                    </div>
                </div>

                {{-- Right Column: Forms --}}
                <div class="w-full md:w-2/3 space-y-8">
                    
                    {{-- Profil Info Form --}}
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-8">
                            <header class="mb-6">
                                <h2 class="text-xl font-bold text-slate-800">
                                    <i class="fas fa-user-edit text-indigo-500 mr-2"></i> {{ __('Informasi Profil') }}
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __("Perbarui foto, nama, dan alamat email akun Anda.") }}
                                </p>
                            </header>

                            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                                @csrf
                            </form>

                            <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div>
                                    <label for="avatar" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Ubah Foto Profil') }}</label>
                                    <input id="avatar" name="avatar" type="file" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors cursor-pointer" />
                                    <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Nama Lengkap') }}</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <i class="fa-regular fa-user text-slate-400"></i>
                                            </div>
                                            <input id="name" name="name" type="text" class="pl-11 w-full text-sm rounded-xl border-slate-200 shadow-sm focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors py-3" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                                        </div>
                                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                    </div>

                                    <div>
                                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Alamat Email') }}</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <i class="fa-regular fa-envelope text-slate-400"></i>
                                            </div>
                                            <input id="email" name="email" type="email" class="pl-11 w-full text-sm rounded-xl border-slate-200 shadow-sm focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors py-3" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                                        </div>
                                        <x-input-error class="mt-2" :messages="$errors->get('email')" />

                                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                            <div class="mt-2 text-sm text-slate-600">
                                                {{ __('Alamat email Anda belum diverifikasi.') }}
                                                <button form="send-verification" class="underline text-sm text-indigo-600 hover:text-indigo-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    {{ __('Kirim ulang') }}
                                                </button>
                                            </div>
                                            @if (session('status') === 'verification-link-sent')
                                                <p class="mt-2 font-medium text-sm text-green-600">
                                                    {{ __('Tautan verifikasi baru telah dikirim.') }}
                                                </p>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 pt-4 border-t border-slate-100 mt-8">
                                    <button type="submit" class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold py-3 px-8 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 text-sm">
                                        {{ __('Simpan Perubahan') }}
                                    </button>
                                    @if (session('status') === 'profile-updated')
                                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-medium text-green-600 flex items-center bg-green-50 px-4 py-2 rounded-full border border-green-100 shadow-sm">
                                            <i class="fas fa-check-circle mr-2"></i> {{ __('Berhasil Disimpan') }}
                                        </p>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Update Password Form --}}
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-8">
                            <header class="mb-6">
                                <h2 class="text-xl font-bold text-slate-800">
                                    <i class="fas fa-shield-alt text-emerald-500 mr-2"></i> {{ __('Ubah Kata Sandi') }}
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __('Gunakan kata sandi yang panjang dan acak untuk keamanan ekstra.') }}
                                </p>
                            </header>

                            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                                @csrf
                                @method('put')

                                <div x-data="{ show: false }">
                                    <label for="update_password_current_password" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Kata Sandi Saat Ini') }}</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-key text-slate-400"></i>
                                        </div>
                                        <input id="update_password_current_password" name="current_password" x-bind:type="show ? 'text' : 'password'" class="pl-11 w-full pr-12 text-sm rounded-xl border-slate-200 shadow-sm focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors py-3" autocomplete="current-password" />
                                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-emerald-600 focus:outline-none transition-colors">
                                            <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div x-data="{ show: false }">
                                        <label for="update_password_password" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Kata Sandi Baru') }}</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <i class="fas fa-lock text-slate-400"></i>
                                            </div>
                                            <input id="update_password_password" name="password" x-bind:type="show ? 'text' : 'password'" class="pl-11 w-full pr-12 text-sm rounded-xl border-slate-200 shadow-sm focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors py-3" autocomplete="new-password" />
                                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-emerald-600 focus:outline-none transition-colors">
                                                <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                            </button>
                                        </div>
                                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                                    </div>

                                    <div x-data="{ show: false }">
                                        <label for="update_password_password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Konfirmasi Kata Sandi Baru') }}</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <i class="fas fa-check-double text-slate-400"></i>
                                            </div>
                                            <input id="update_password_password_confirmation" name="password_confirmation" x-bind:type="show ? 'text' : 'password'" class="pl-11 w-full pr-12 text-sm rounded-xl border-slate-200 shadow-sm focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors py-3" autocomplete="new-password" />
                                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-emerald-600 focus:outline-none transition-colors">
                                                <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                            </button>
                                        </div>
                                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 pt-4 border-t border-slate-100 mt-8">
                                    <button type="submit" class="bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-bold py-3 px-8 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 text-sm">
                                        {{ __('Perbarui Sandi') }}
                                    </button>
                                    @if (session('status') === 'password-updated')
                                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-medium text-emerald-600 flex items-center bg-emerald-50 px-4 py-2 rounded-full border border-emerald-100 shadow-sm">
                                            <i class="fas fa-check-circle mr-2"></i> {{ __('Berhasil Disimpan') }}
                                        </p>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Delete Account --}}
                    <div class="bg-red-50 rounded-3xl border border-red-100 overflow-hidden shadow-sm">
                        <div class="p-8">
                            <header class="mb-4">
                                <h2 class="text-xl font-bold text-red-700">
                                    <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ __('Hapus Akun Permanen') }}
                                </h2>
                                <p class="mt-2 text-sm text-red-600/80 font-medium">
                                    {{ __('Setelah akun dihapus, seluruh data, profil, dan riwayat akan hilang selamanya. Proses ini tidak dapat dibatalkan.') }}
                                </p>
                            </header>

                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                                    class="mt-2 inline-flex items-center justify-center bg-white hover:bg-red-600 border border-red-200 hover:border-red-600 text-red-600 hover:text-white font-bold py-2.5 px-6 rounded-xl transition-all duration-300 shadow-sm text-sm">
                                <i class="fas fa-trash-alt mr-2"></i> {{ __('Hapus Akun Saya') }}
                            </button>

                            <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                                <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
                                    @csrf
                                    @method('delete')

                                    <div class="text-center mb-6">
                                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                                            <i class="fa-solid fa-triangle-exclamation text-2xl text-red-600"></i>
                                        </div>
                                        <h2 class="text-2xl font-bold text-slate-900 mb-2">
                                            {{ __('Konfirmasi Hapus Akun') }}
                                        </h2>
                                        <p class="text-sm text-slate-600">
                                            {{ __('Masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini secara permanen.') }}
                                        </p>
                                    </div>

                                    <div class="mb-8">
                                        <label for="password" class="sr-only">{{ __('Password') }}</label>
                                        <div class="relative" x-data="{ show: false }">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <i class="fas fa-lock text-slate-400"></i>
                                            </div>
                                            <input id="password" name="password" x-bind:type="show ? 'text' : 'password'" class="pl-11 block w-full pr-12 rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors py-3 text-sm" placeholder="{{ __('Kata Sandi Anda') }}" />
                                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-red-500 focus:outline-none transition-colors">
                                                <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                            </button>
                                        </div>
                                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-center" />
                                    </div>

                                    <div class="flex justify-center gap-4">
                                        <button type="button" x-on:click="$dispatch('close')" class="w-1/2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold py-3 px-6 rounded-xl text-sm transition-colors shadow-sm">
                                            {{ __('Batal') }}
                                        </button>
                                        <button type="submit" class="w-1/2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl shadow-md transition-colors text-sm">
                                            {{ __('Yakin, Hapus') }}
                                        </button>
                                    </div>
                                </form>
                            </x-modal>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
