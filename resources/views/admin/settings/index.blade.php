@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="p-6 sm:p-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Pengaturan Aplikasi</h1>
        <p class="text-gray-600 mt-1">Ubah konfigurasi penting untuk website Anda melalui form di bawah ini.</p>
    </div>

    @if (session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm p-6 sm:p-8 border border-gray-200">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                
                <!-- Biaya Layanan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div class="md:col-span-1">
                        <label for="biaya_layanan" class="block text-base font-medium text-gray-700">
                            Biaya Layanan (Rp)
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Biaya yang akan ditambahkan pada setiap transaksi booking.</p>
                    </div>
                    <div class="md:col-span-2">
                        <div class="relative max-w-xs">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">Rp</span>
                            <input type="number" id="biaya_layanan" name="biaya_layanan" value="{{ $settings['biaya_layanan'] ?? '0' }}"
                                   class="pl-8 w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition p-3"
                                   placeholder="Contoh: 2000">
                        </div>
                    </div>
                </div>
                
                <hr class="border-t border-gray-200">

                <!-- Nomor WhatsApp Admin -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div class="md:col-span-1">
                        <label for="nomor_whatsapp_admin" class="block text-base font-medium text-gray-700">
                            Nomor WhatsApp Admin
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Nomor yang akan dihubungi oleh pelanggan jika ada pertanyaan. Gunakan format 62.</p>
                    </div>
                    <div class="md:col-span-2">
                        <div class="relative max-w-xs">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </span>
                            <input type="tel" id="nomor_whatsapp_admin" name="nomor_whatsapp_admin" value="{{ $settings['nomor_whatsapp_admin'] ?? '' }}"
                                   class="pl-10 w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition p-3"
                                   placeholder="Contoh: 6281234567890">
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- ACTION BUTTONS -->
            <div class="flex items-center justify-end pt-8 mt-8 border-t border-gray-200">
                <button type="submit" 
                        class="px-8 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
