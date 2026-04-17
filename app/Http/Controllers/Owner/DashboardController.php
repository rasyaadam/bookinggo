<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the owner dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $ownerId = Auth::id();

        // Get IDs of lapangans owned by the user for efficient querying
        $lapanganIds = Lapangan::where('owner_id', $ownerId)->pluck('id');

        // --- QUERIES FOR STATISTIC CARDS ---

        // 1. Total lapangan milik owner
        $totalLapangan = $lapanganIds->count();

        // 2. Total booking HARI INI
        $bookingHariIni = Booking::whereIn('lapangan_id', $lapanganIds)
            ->whereDate('tanggal_booking', Carbon::today())
            ->count();

        // 3. Total booking BULAN INI
        $bookingBulanIni = Booking::whereIn('lapangan_id', $lapanganIds)
            ->whereBetween('tanggal_booking', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->count();

        // 4. Estimasi pendapatan (Potensi total dari booking yang sah)
        // Menghitung total_harga dari semua booking yang statusnya bukan pending/cancelled
        $estimasiPendapatan = Booking::whereIn('lapangan_id', $lapanganIds)
            ->whereIn('status', ['dp_paid', 'paid', 'completed'])
            ->sum('total_harga');

        // 5. Total Pendapatan Riil (Uang yang sudah benar-benar masuk)
        // Diambil dari tabel pembayaran yang statusnya sudah 'diterima'
        $totalPendapatanRiil = \App\Models\Pembayaran::whereIn('booking_id', function($query) use ($lapanganIds) {
                $query->select('id')->from('bookings')->whereIn('lapangan_id', $lapanganIds);
            })
            ->where('status_pembayaran', 'diterima')
            ->sum('jumlah_bayar');

        // 6. Daftar booking terbaru (limit 5) - untuk tabel
        $recentBookings = Booking::with(['user', 'lapangan'])
            ->whereIn('lapangan_id', $lapanganIds)
            ->latest('created_at')
            ->take(5)
            ->get();

        // 7. Data untuk Grafik Pendapatan Harian
        $filterYear = request('year', date('Y'));
        $filterMonth = request('month', date('m'));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$filterMonth, (int)$filterYear);
        
        $dailyRevenueRaw = \App\Models\Pembayaran::whereIn('booking_id', function($query) use ($lapanganIds) {
                $query->select('id')->from('bookings')->whereIn('lapangan_id', $lapanganIds);
            })
            ->where('status_pembayaran', 'diterima')
            ->whereYear('created_at', $filterYear)
            ->whereMonth('created_at', $filterMonth)
            ->selectRaw('DAY(created_at) as day, SUM(jumlah_bayar) as total')
            ->groupBy('day')
            ->pluck('total', 'day');
            
        $revenueChartLabels = [];
        $revenueChartData = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $revenueChartLabels[] = $i;
            $revenueChartData[] = (float) $dailyRevenueRaw->get($i, 0);
        }

        // 8. Data untuk Grafik Lapangan Terlaris (Berdasarkan jumlah booking sukses di bulan yang dipilih)
        $topLapanganRaw = Booking::whereIn('lapangan_id', $lapanganIds)
            ->whereYear('tanggal_booking', $filterYear)
            ->whereMonth('tanggal_booking', $filterMonth)
            ->selectRaw('lapangan_id, count(*) as total')
            ->whereIn('status', ['paid', 'dp_paid', 'completed', 'confirmed'])
            ->groupBy('lapangan_id')
            ->orderByDesc('total')
            ->take(5)
            ->with(['lapangan' => function($q) { $q->select('id', 'name'); }])
            ->get();
            
        $chartLapanganLabels = $topLapanganRaw->map(function($item) { return $item->lapangan->name; })->toArray();
        $chartLapanganData = $topLapanganRaw->pluck('total')->toArray();

        // --- FETCH AKTIVITAS TERBARU (Booking & Pembayaran) ---
        $recentActivities = collect();

        // Ambil 5 Booking Terbaru untuk Aktivitas
        $aktivitasBookings = Booking::with(['user', 'lapangan'])
            ->whereIn('lapangan_id', $lapanganIds)
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($booking) {
                return [
                    'type' => 'booking',
                    'title' => 'Booking Baru dari ' . ($booking->user->name ?? 'Pelanggan'),
                    'desc' => 'Lapangan: ' . ($booking->lapangan->name ?? '-') . ' - Jadwal: ' . \Carbon\Carbon::parse($booking->tanggal_booking)->format('d/m/Y'),
                    'time' => $booking->created_at,
                    'color' => 'indigo',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>'
                ];
            });

        // Ambil 5 Pembayaran Terbaru untuk Aktivitas
        // Memakai nested query untuk memastikan hanya pembayaran untuk lapangan milik owner
        $aktivitasPembayaran = \App\Models\Pembayaran::with(['user', 'booking.lapangan'])
            ->whereIn('booking_id', function ($query) use ($lapanganIds) {
                $query->select('id')->from('bookings')->whereIn('lapangan_id', $lapanganIds);
            })
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($payment) {
                 return [
                    'type' => 'payment',
                    'title' => 'Pembayaran ' . ucfirst($payment->payment_type) . ' diterima',
                    'desc' => 'Dari: ' . ($payment->user->name ?? '-') . ' - Rp ' . number_format($payment->jumlah_bayar, 0, ',', '.'),
                    'time' => $payment->created_at,
                    'color' => 'sky',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0-1v-1m-1 11h2M3 12h18M3 12a9 9 0 0018 0H3z" />'
                 ];
            });

        // Gabungkan dan urutkan berdasarkan waktu (terbaru dulu)
        $recentActivities = $recentActivities->concat($aktivitasBookings)
            ->concat($aktivitasPembayaran)
            ->sortByDesc('time')
            ->take(3); // Ambil 3 aktivitas terbaru saja untuk dashboard

        return view('owner.dashboard', compact(
            'totalLapangan',
            'bookingBulanIni',
            'bookingHariIni',
            'estimasiPendapatan',
            'totalPendapatanRiil',
            'recentBookings',
            'recentActivities',
            'revenueChartLabels',
            'revenueChartData',
            'chartLapanganLabels',
            'chartLapanganData',
            'filterYear',
            'filterMonth'
        ));
    }
}
