<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $recentActivities = collect();

        // Ambil Booking (misal 50 terbaru)
        $bookings = Booking::with(['user', 'lapangan'])->latest()->take(50)->get();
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

        // Ambil Pembayaran (misal 50 terbaru)
        $payments = Pembayaran::with(['booking.lapangan', 'user'])->where('status_pembayaran', 'diterima')->latest()->take(50)->get();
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

        // Urutkan
        $activities = $recentActivities->sortByDesc('time')->values();

        // Pagination
        $page = request()->get('page', 1);
        $perPage = 10;
        $paginatedItems = $activities->slice(($page - 1) * $perPage, $perPage)->all();
        $activities = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems, 
            $activities->count(), 
            $perPage, 
            $page, 
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.activities.index', compact('activities'));
    }
}
