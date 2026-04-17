<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ActivityController extends Controller
{
    /**
     * Display all activity logs for the owner.
     */
    public function index()
    {
        $ownerId = Auth::id();
        $lapanganIds = Lapangan::where('owner_id', $ownerId)->pluck('id');

        // Fetch Bookings for Activity
        $aktivitasBookings = Booking::with(['user', 'lapangan'])
            ->whereIn('lapangan_id', $lapanganIds)
            ->latest('created_at')
            ->take(50) // More for the dedicated page
            ->get()
            ->map(function ($booking) {
                return [
                    'type' => 'booking',
                    'title' => 'Booking Baru dari ' . ($booking->user->name ?? 'Pelanggan'),
                    'desc' => 'Lapangan: ' . ($booking->lapangan->name ?? '-') . ' - Jadwal: ' . Carbon::parse($booking->tanggal_booking)->format('d/m/Y'),
                    'time' => $booking->created_at,
                    'color' => 'indigo',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>'
                ];
            });

        // Fetch Payments for Activity
        $aktivitasPembayaran = Pembayaran::with(['user', 'booking.lapangan'])
            ->whereIn('booking_id', function ($query) use ($lapanganIds) {
                $query->select('id')->from('bookings')->whereIn('lapangan_id', $lapanganIds);
            })
            ->latest('created_at')
            ->take(50) // More for the dedicated page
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

        // Combine and Sort
        $allActivities = collect($aktivitasBookings)
            ->concat($aktivitasPembayaran)
            ->sortByDesc('time')
            ->values();

        // Pagination
        $page = request()->get('page', 1);
        $perPage = 10;
        $paginatedItems = $allActivities->slice(($page - 1) * $perPage, $perPage)->all();
        $allActivities = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems, 
            $allActivities->count(), 
            $perPage, 
            $page, 
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('owner.activities.index', compact('allActivities'));
    }
}
