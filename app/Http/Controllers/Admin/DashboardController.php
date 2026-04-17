<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Statistik Utama
        $stats = [
            'totalOwner' => User::where('role', 'owner')->count(),
            'totalLapangan' => Lapangan::count(),
            'totalBooking' => Booking::count(),
            'totalTransaksi' => Pembayaran::where('status_pembayaran', 'diterima')->sum('jumlah_bayar'),
        ];

        // 2. Ambil Data Grafik (Booking 7 Hari Terakhir)
        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('D'); // Nama hari singkat (Sen, Sel, dst)
            $chartData[] = Booking::whereDate('created_at', $date)->count();
        }

        // 3. Ambil Aktivitas Terbaru (Gabungan Booking, Pembayaran, Lapangan)
        $recentActivities = collect();

        // 4. Ambil Lapangan Terpopuler (Top 5)
        $popularLapangans = Lapangan::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Ambil 5 booking terbaru
        $bookings = Booking::with(['user', 'lapangan'])->latest()->take(5)->get();
        foreach ($bookings as $b) {
            $recentActivities->push([
                'type' => 'booking',
                'title' => 'Booking Baru',
                'desc' => ($b->user->name ?? $b->customer_name_offline ?? 'Pelanggan') . ' memesan ' . ($b->lapangan->name ?? 'Lapangan'),
                'time' => $b->created_at,
                'color' => 'indigo',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>'
            ]);
        }

        // Ambil 5 pembayaran terbaru
        $payments = Pembayaran::with(['booking', 'user'])->where('status_pembayaran', 'diterima')->latest()->take(5)->get();
        foreach ($payments as $p) {
            $recentActivities->push([
                'type' => 'payment',
                'title' => 'Pembayaran Masuk',
                'desc' => 'Uang Rp ' . number_format($p->jumlah_bayar, 0, ',', '.') . ' diterima dari ' . ($p->user->name ?? 'Pelanggan'),
                'time' => $p->created_at,
                'color' => 'emerald',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0-1v-1m-1 11h2M3 12h18M3 12a9 9 0 0018 0H3z" />'
            ]);
        }

        // Urutkan semua aktivitas berdasarkan waktu terbaru dan ambil 3 teratas untuk dashboard
        $recentActivities = $recentActivities->sortByDesc('time')->take(3);

        if ($request->ajax() && $request->has('stats_only')) {
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'chart' => [
                    'labels' => $chartLabels,
                    'data' => $chartData
                ]
            ]);
        }

        return view('admin.dashboard', compact('stats', 'chartLabels', 'chartData', 'recentActivities', 'popularLapangans'));
    }
}
