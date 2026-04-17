<x-owner-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('Ringkasan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header Section --}}
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Performa Keuangan</h1>
                <p class="text-gray-500 font-medium mt-1 text-sm">Data pendapatan dari semua lapangan Anda secara real-time.</p>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-sm font-bold text-emerald-600 uppercase tracking-wider mb-2">Total Pendapatan</p>
                        <p class="text-4xl font-black text-gray-900 tracking-tight">
                            Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-sm font-bold text-blue-600 uppercase tracking-wider mb-2">Pendapatan Hari Ini</p>
                        <p class="text-4xl font-black text-gray-900 tracking-tight">
                            Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-sm font-bold text-indigo-600 uppercase tracking-wider mb-2">Pendapatan Bulan Ini</p>
                        <p class="text-4xl font-black text-gray-900 tracking-tight">
                            Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Transactions Table --}}
            <div class="mt-10 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-bold text-gray-900">Riwayat Transaksi</h2>
                    <p class="text-xs text-gray-500 mt-1">Daftar semua transaksi yang tercatat.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Sumber</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse ($transactions as $transaction)
                                <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <p class="text-sm font-semibold text-gray-800">{{ \Carbon\Carbon::parse($transaction['tanggal'])->format('d M Y') }}</p>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <p class="text-sm text-gray-600 font-medium">{{ $transaction['deskripsi'] }}</p>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                            @if($transaction['sumber'] == 'Online') bg-indigo-50 text-indigo-700 border border-indigo-100
                                            @else bg-emerald-50 text-emerald-700 border border-emerald-100 @endif">
                                            {{ $transaction['sumber'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-center">
                                        @php
                                            $statusClass = '';
                                            switch (strtolower($transaction['status_pembayaran'])) {
                                                case 'dp':
                                                case 'down_payment':
                                                    $statusClass = 'bg-blue-100 text-blue-700 border-blue-200'; break;
                                                case 'lunas':
                                                case 'dibayar':
                                                case 'diterima':
                                                case 'paid':
                                                    $statusClass = 'bg-green-100 text-green-700 border-green-200'; break;
                                                case 'selesai':
                                                case 'completed':
                                                    $statusClass = 'bg-emerald-100 text-emerald-800 border-emerald-200'; break;
                                                case 'pending':
                                                case 'menunggu_pembayaran':
                                                case 'menunggu pembayaran':
                                                    $statusClass = 'bg-yellow-100 text-yellow-700 border-yellow-200'; break;
                                                case 'batal':
                                                case 'dibatalkan':
                                                case 'cancelled':
                                                case 'expire':
                                                case 'cancel':
                                                    $statusClass = 'bg-red-100 text-red-700 border-red-200'; break;
                                                default: 
                                                    $statusClass = 'bg-gray-100 text-gray-700 border-gray-200';
                                            }
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClass }}">
                                            {{ strtoupper(['dp' => 'DP', 'down_payment' => 'DP', 'lunas' => 'Lunas', 'dibayar' => 'Lunas', 'diterima' => 'Diterima', 'paid' => 'Lunas', 'selesai' => 'Selesai', 'completed' => 'Selesai', 'pending' => 'Menunggu', 'menunggu_pembayaran' => 'Menunggu Pembayaran', 'menunggu pembayaran' => 'Menunggu Pembayaran', 'batal' => 'Batal', 'dibatalkan' => 'Dibatalkan', 'cancelled' => 'Dibatalkan', 'expire' => 'Kedaluwarsa', 'cancel' => 'Batal'][strtolower($transaction['status_pembayaran'])] ?? str_replace('_', ' ', $transaction['status_pembayaran'])) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-right">
                                        <p class="text-sm font-semibold text-gray-900">Rp{{ number_format($transaction['jumlah'], 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="bg-gray-50 p-6 rounded-full mb-4 border border-gray-100">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" /></svg>
                                            </div>
                                            <p class="text-xl font-black text-gray-300 uppercase tracking-widest italic">Belum Ada Transaksi</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 pb-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-owner-layout>
