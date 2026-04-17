<div>
    <table class="min-w-full divide-y divide-gray-200 bg-white">
        <thead class="bg-slate-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lapangan</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pelanggan</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal & Jam</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Harga</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status Booking</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status Pembayaran</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($bookings as $booking)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $booking->lapangan->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        {{-- Tampilkan nama pelanggan offline jika user_id kosong --}}
                        {{ $booking->user->name ?? $booking->customer_name_offline ?? 'Pelanggan Offline' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d M Y') }}, {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $bookingStatusClass = '';
                            switch ($booking->status) {
                                case 'pending':
                                case 'pending_payment':
                                    $bookingStatusClass = 'bg-yellow-100 text-yellow-800';
                                    break;
                                case 'dibayar':
                                case 'dp_paid':
                                    $bookingStatusClass = 'bg-sky-100 text-sky-800';
                                    break;
                                case 'confirmed':
                                case 'dikonfirmasi':
                                case 'selesai':
                                case 'paid':
                                case 'completed':
                                    $bookingStatusClass = 'bg-emerald-100 text-emerald-800';
                                    break;
                                case 'ditolak':
                                case 'dibatalkan':
                                case 'cancelled':
                                case 'cancelled_by_owner':
                                    $bookingStatusClass = 'bg-red-100 text-red-800';
                                    break;
                                default:
                                    $bookingStatusClass = 'bg-slate-100 text-slate-800';
                                    break;
                            }
                        @endphp
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $bookingStatusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $paymentStatus = 'Belum Dibayar'; 
                            $paymentStatusClass = 'bg-slate-100 text-slate-800';

                            // Ambil data pembayaran terakhir karena relasi hasMany (Collection)
                            $lastPayment = $booking->pembayaran->last();

                            if ($lastPayment) {
                                $paymentStatus = $lastPayment->status_pembayaran;
                                switch ($paymentStatus) {
                                    case 'unpaid':
                                        $paymentStatus = 'Belum Dibayar';
                                        $paymentStatusClass = 'bg-slate-100 text-slate-800';
                                        break;
                                    case 'pending':
                                    case 'menunggu_verifikasi':
                                        $paymentStatus = 'Menunggu Verifikasi';
                                        $paymentStatusClass = 'bg-yellow-100 text-yellow-800';
                                        break;
                                    case 'diterima':
                                    case 'approved':
                                    case 'completed':
                                        // Cek apakah sudah lunas atau baru DP
                                        $totalPaid = $booking->pembayaran->where('status_pembayaran', 'diterima')->sum('jumlah_bayar');
                                        if ($totalPaid >= $booking->total_harga) {
                                            $paymentStatus = 'Lunas';
                                            $paymentStatusClass = 'bg-emerald-100 text-emerald-800';
                                        } else {
                                            $paymentStatus = 'DP Dibayar';
                                            $paymentStatusClass = 'bg-indigo-100 text-indigo-800';
                                        }
                                        break;
                                    case 'ditolak':
                                    case 'failed':
                                        $paymentStatus = 'Ditolak';
                                        $paymentStatusClass = 'bg-red-100 text-red-800';
                                        break;
                                    default:
                                        $paymentStatus = ucfirst($paymentStatus);
                                        $paymentStatusClass = 'bg-slate-100 text-slate-800';
                                        break;
                                }
                            } else {
                                // Jika tidak ada record pembayaran, cek status booking (misal booking offline owner langsung confirmed)
                                if (in_array($booking->status, ['paid', 'confirmed', 'completed'])) {
                                    $paymentStatus = 'Lunas';
                                    $paymentStatusClass = 'bg-emerald-100 text-emerald-800';
                                } elseif (in_array($booking->status, ['ditolak', 'cancelled', 'cancelled_by_owner'])) {
                                    $paymentStatus = 'Dibatalkan';
                                    $paymentStatusClass = 'bg-red-100 text-red-800';
                                } else {
                                    $paymentStatus = 'Belum Dibayar';
                                    $paymentStatusClass = 'bg-red-100 text-red-800';
                                }
                            }
                        @endphp
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $paymentStatusClass }}">
                            {{ $paymentStatus }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                        <x-empty-state
                            icon="fas fa-search"
                            title="Tidak ada data untuk periode ini."
                            description="Coba ubah filter tanggal untuk melihat laporan."
                        />
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
