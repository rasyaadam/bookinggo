@extends('layouts.admin')

@section('title', 'Rekapan Owner')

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
                <h1 class="text-3xl font-bold text-slate-800">Rekapan Pendapatan Owner</h1>
                <p class="text-slate-600 mt-1">Monitoring agregasi jumlah booking dan pendapatan per owner.</p>
            </div>
            <div>
                 <a href="{{ route('admin.bookings.transactions') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Semua Transaksi
                 </a>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-slate-100 mb-8">
            <form action="{{ route('admin.bookings.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 items-end">
                    
                    {{-- Pencarian Nama Owner --}}
                    <div>
                        <label for="search" class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Pilih Owner
                        </label>
                        <select name="search" id="search" class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-2.5 text-sm font-medium text-slate-700">
                            <option value="">Semua Owner</option>
                            @foreach($allOwners as $o)
                                <option value="{{ $o->id }}" @selected(request('search') == $o->id)>{{ $o->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dari Tanggal --}}
                    <div>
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
                    <div>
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

                    {{-- Tombol Aksi --}}
                    <div class="flex items-center gap-2">
                         <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2.5 rounded-xl shadow-lg transition transform hover:scale-[1.02] active:scale-95 text-xs flex items-center justify-center uppercase tracking-widest">
                            Filter
                        </button>
                         <a href="{{ route('admin.bookings.index') }}" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 rounded-xl transition text-xs text-center uppercase tracking-widest">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-100">
            <div class="min-w-full overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Owner</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Jml Lapangan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Total Booking</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pendapatan (Gross)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($owners as $owner)
                        <tr class="hover:bg-slate-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-bold text-slate-800">{{ $owner->name }}</div>
                                <div class="text-xs text-slate-500 cursor-pointer hover:text-indigo-600">{{ $owner->email }} | {{ $owner->phone ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <span class="bg-slate-100 text-slate-700 py-1 px-3 rounded-full text-xs font-bold border border-slate-200">
                                    {{ $owner->lapangans_count }} Lapangan
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <span class="bg-indigo-50 text-indigo-700 py-1 px-3 rounded-full text-xs font-bold border border-indigo-100">
                                    {{ $owner->bookings_count }} Transaksi
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-slate-900 border-l border-slate-100 bg-emerald-50/30">
                                Rp {{ number_format($owner->bookings_sum_total_harga ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-12 text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    Tidak ada data owner yang ditemukan.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($owners->hasPages())
            <div class="px-6 py-4 bg-white border-t border-slate-100">
                {{ $owners->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
