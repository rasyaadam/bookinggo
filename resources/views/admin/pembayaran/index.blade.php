@extends('layouts.admin')

@section('title', 'Monitoring Transaksi')

@section('content')
<div x-data="{ loading: true }" x-init="() => setTimeout(() => loading = false, 500)">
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
                <h1 class="text-3xl font-bold text-slate-800">Monitoring Transaksi</h1>
                <p class="text-slate-600 mt-1">Monitor semua transaksi pembayaran yang masuk.</p>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="min-w-full overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Lapangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal Transaksi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Total Bayar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $paymentBadges = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'success' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        @forelse($pembayarans as $pembayaran)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-medium text-slate-800">{{ $pembayaran->booking->user->name ?? 'N/A' }}</div>
                                <div class="text-xs">{{ $pembayaran->booking->user->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-medium text-slate-800">{{ $pembayaran->booking->lapangan->nama ?? 'N/A' }}</div>
                                <div class="text-xs">Owner: {{ $pembayaran->booking->lapangan->user->name ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div class="font-medium text-slate-800">{{ $pembayaran->created_at->isoFormat('dddd, D MMMM YYYY') }}</div>
                                <div class="text-xs">{{ $pembayaran->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">
                                Rp {{ number_format($pembayaran->booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full {{ $paymentBadges[$pembayaran->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ['pending' => 'Menunggu', 'paid' => 'Lunas', 'success' => 'Berhasil', 'failed' => 'Gagal', 'cancelled' => 'Dibatalkan'][$pembayaran->status] ?? ucfirst($pembayaran->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-slate-500">
                                Tidak ada data transaksi pembayaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($pembayarans->hasPages())
            <div class="px-6 py-4 bg-white border-t">
                {{ $pembayarans->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
