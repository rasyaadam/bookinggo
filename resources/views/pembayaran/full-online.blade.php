<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran Penuh Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">Pelunasan untuk Booking Lapangan #{{ $booking->id }}</h3>

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-md">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if (session('info'))
                        <div class="mb-4 p-4 bg-blue-100 text-blue-700 border border-blue-300 rounded-md">
                            {{ session('info') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-md">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-6 p-4 border rounded-md bg-gray-50">
                        <p class="text-lg font-semibold mb-2">Jumlah Pembayaran yang Harus Dilunasi:</p>
                        <p class="text-3xl font-bold text-indigo-600">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600 mt-2">Total harga booking: <span class="font-medium">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span></p>
                        <p class="text-sm text-gray-600">Down Payment terbayar: <span class="font-medium">Rp {{ number_format($booking->dp_paid_amount, 0, ',', '.') }}</span></p>
                        <p class="text-sm text-gray-600">Booking untuk lapangan: <span class="font-medium">{{ $booking->lapangan->name }}</span></p>
                        <p class="text-sm text-gray-600">Tanggal: <span class="font-medium">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('dddd, D MMMM Y') }}</span></p>
                        <p class="text-sm text-gray-600">Waktu: <span class="font-medium">{{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</span></p>
                    </div>

                    <p class="mb-4 text-gray-700">Silakan lakukan pelunasan pembayaran.</p>
                    {{-- Placeholder for alternative payment instructions if any --}}
                    
                    <p class="mt-4 text-sm text-gray-600">Setelah pembayaran penuh berhasil, booking Anda akan berstatus lunas.</p>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
