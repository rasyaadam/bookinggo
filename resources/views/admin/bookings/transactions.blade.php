@extends('layouts.admin')

@section('title', 'Monitoring Booking')

@section('content')
<div x-data="{ loading: true }" x-init="() => setTimeout(() => loading = false, 300)">
    <!-- Loading Overlay -->
    <div x-show="loading" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-cloak>
        <div class="bg-white rounded-xl p-8 flex flex-col items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mb-4"></div>
            <p class="text-gray-700">Memuat data...</p>
        </div>
    </div>

    <div x-show="!loading" x-cloak>
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Monitoring Booking</h1>
                <p class="text-slate-600 mt-1">Monitor semua booking yang masuk dari seluruh venue.</p>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-slate-100 mb-8">
            <form action="{{ route('admin.bookings.transactions') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    
                    {{-- Dari Tanggal --}}
                    <div class="lg:col-span-3">
                        <label for="tgl_mulai" class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Dari Tanggal
                        </label>
                        <input type="date" name="tgl_mulai" id="tgl_mulai" 
                            class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-2.5 text-sm" 
                            value="{{ request('tgl_mulai') }}">
                    </div>

                    {{-- Sampai Tanggal --}}
                    <div class="lg:col-span-3">
                        <label for="tgl_selesai" class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Sampai Tanggal
                        </label>
                        <input type="date" name="tgl_selesai" id="tgl_selesai" 
                            class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-2.5 text-sm" 
                            value="{{ request('tgl_selesai') }}">
                    </div>

                    {{-- Filter Status --}}
                    <div class="lg:col-span-3">
                        <label for="status" class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Status Booking
                        </label>
                        <select name="status" id="status" class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-2.5 text-sm font-medium text-slate-700">
                            <option value="">Semua Status</option>
                            <option value="pending_payment" @selected(request('status') == 'pending_payment')>Menunggu Pembayaran</option>
                            <option value="dp_paid" @selected(request('status') == 'dp_paid')>DP Dibayar</option>
                            <option value="paid" @selected(request('status') == 'paid')>Lunas</option>
                            <option value="confirmed" @selected(request('status') == 'confirmed')>Dikonfirmasi (Offline)</option>
                            <option value="completed" @selected(request('status') == 'completed')>Selesai</option>
                            <option value="cancelled" @selected(request('status') == 'cancelled')>Dibatalkan</option>
                        </select>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="lg:col-span-3 flex items-center gap-2">
                         <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2.5 rounded-xl shadow-lg transition transform hover:scale-[1.02] active:scale-95 text-xs flex items-center justify-center uppercase tracking-widest">
                            Filter
                        </button>
                         <a href="{{ route('admin.bookings.transactions') }}" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 rounded-xl transition text-xs text-center uppercase tracking-widest">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Bookings Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="min-w-full overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">User / Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Lapangan & Owner</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Jadwal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Sumber</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Total Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-bold text-slate-800">{{ $booking->user->name ?? $booking->customer_name_offline ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-500">{{ $booking->user->email ?? $booking->customer_phone_offline ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-semibold text-indigo-600">{{ $booking->lapangan->name ?? 'N/A' }}</div>
                                <div class="text-xs italic text-slate-500">Owner: {{ $booking->lapangan->owner->name ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('dddd, D MMM YYYY') }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($booking->booking_type === 'offline')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        OFFLINE
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        ONLINE
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-slate-900">
                                Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClass = '';
                                    switch ($booking->status) {
                                        case 'pending_payment': $statusClass = 'bg-gray-100 text-gray-800'; break;
                                        case 'pending': $statusClass = 'bg-yellow-100 text-yellow-800'; break;
                                        case 'dibayar': $statusClass = 'bg-sky-100 text-sky-800'; break;
                                        case 'confirmed':
                                        case 'dikonfirmasi': $statusClass = 'bg-green-100 text-green-800'; break;
                                        case 'ditolak': $statusClass = 'bg-red-100 text-red-800'; break;
                                        case 'selesai': $statusClass = 'bg-slate-100 text-slate-800'; break;
                                        case 'paid': $statusClass = 'bg-emerald-100 text-emerald-800'; break;
                                        default: $statusClass = 'bg-slate-100 text-slate-800'; break;
                                    }
                                @endphp
                                <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full {{ $statusClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-slate-500">
                                Tidak ada data booking yang cocok dengan filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bookings->hasPages())
            <div class="px-6 py-4 bg-white border-t">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
