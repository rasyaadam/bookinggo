<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Session Messages --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded-md">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-md">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('whatsapp_owner_link'))
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">Penting: Bukti pembayaran Anda berhasil diupload! Mohon informasikan kepada Owner lapangan untuk konfirmasi:</span>
                    <a href="{{ session('whatsapp_owner_link') }}" target="_blank" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md mt-2">
                        Hubungi Owner via WhatsApp
                    </a>
                </div>
            @endif

            <h2 class="text-3xl font-bold text-gray-800 mb-6">Daftar Booking Saya</h2>

            <div class="grid grid-cols-1 gap-6">
                @forelse ($bookings as $booking)
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                            <div>
                                <h3 class="font-bold text-xl text-gray-900 mb-1">Lapangan: {{ $booking->lapangan->name }}</h3>
                                <p class="text-gray-700 text-base">Jadwal: {{ \Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('dddd, D MMMM Y') }}, {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</p>
                                <p class="text-gray-700 text-base mt-1">Harga Total: Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex flex-col items-end mt-4 md:mt-0">
                                @php
                                    $bookingStatusClass = '';
                                    switch ($booking->status_booking) {
                                        case 'pending': $bookingStatusClass = 'bg-yellow-100 text-yellow-800'; break;
                                        case 'dikonfirmasi': $bookingStatusClass = 'bg-green-100 text-green-800'; break;
                                        case 'ditolak': $bookingStatusClass = 'bg-red-100 text-red-800'; break;
                                        case 'selesai': $bookingStatusClass = 'bg-gray-100 text-gray-800'; break;
                                        default: $bookingStatusClass = 'bg-gray-100 text-gray-800'; break;
                                    }
                                @endphp
                                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $bookingStatusClass }}">
                                    Booking: {{ ['pending' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'ditolak' => 'Ditolak', 'selesai' => 'Selesai'][$booking->status_booking] ?? ucfirst(str_replace('_', ' ', $booking->status_booking)) }}
                                </span>

                                @php
                                    $paymentStatusClass = '';
                                    switch ($booking->status_pembayaran) {
                                        case 'unpaid': $paymentStatusClass = 'bg-red-100 text-red-800'; break;
                                        case 'waiting': $paymentStatusClass = 'bg-blue-100 text-blue-800'; break;
                                        case 'paid': $paymentStatusClass = 'bg-green-100 text-green-800'; break;
                                        case 'rejected': $paymentStatusClass = 'bg-orange-100 text-orange-800'; break;
                                        case 'expired': $paymentStatusClass = 'bg-gray-100 text-gray-800'; break;
                                        default: $paymentStatusClass = 'bg-gray-100 text-gray-800'; break;
                                    }
                                @endphp
                                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $paymentStatusClass }} mt-2">
                                    Pembayaran: {{ ['unpaid' => 'Belum Dibayar', 'waiting' => 'Menunggu', 'paid' => 'Lunas', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa'][$booking->status_pembayaran] ?? ucfirst(str_replace('_', ' ', $booking->status_pembayaran)) }}
                                </span>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-4 border-t pt-4 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-2">
                            @if($booking->status_booking === 'dikonfirmasi' && $booking->status_pembayaran === 'unpaid')
                                <a href="{{ route('pembayaran.create', $booking->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    <i class="fas fa-upload mr-2"></i> Upload Bukti Pembayaran
                                </a>
                            @elseif($booking->status_pembayaran === 'waiting')
                                <p class="text-sm text-gray-600">Bukti pembayaran sudah diupload, menunggu verifikasi.</p>
                                @if($booking->pembayaran && $booking->pembayaran->bukti_pembayaran)
                                    <a href="{{ Storage::url($booking->pembayaran->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                        <i class="fas fa-eye mr-2"></i> Lihat Bukti
                                    </a>
                                @endif
                            @elseif($booking->status_pembayaran === 'rejected')
                                <p class="text-sm text-red-600">Pembayaran ditolak. Silakan upload ulang atau hubungi admin.</p>
                                <a href="{{ route('pembayaran.create', $booking->id) }}" class="inline-flex items-center px-4 py-2 bg-orange-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                                    <i class="fas fa-redo mr-2"></i> Upload Ulang Pembayaran
                                </a>
                            @elseif($booking->status_pembayaran === 'paid')
                                <p class="text-sm text-green-600">Pembayaran berhasil dikonfirmasi.</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state
                            icon="fas fa-calendar-day"
                            title="Anda belum memiliki booking."
                            description="Temukan lapangan favorit Anda dan mulai booking sekarang!"
                            button-text="Cari Lapangan"
                            button-route="lapangan.index"
                        />
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
