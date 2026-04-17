<?php

namespace App\Http\Controllers\Owner;

use App\Exports\BookingsExport;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $ownerId = Auth::id();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $query = Booking::with(['lapangan', 'user', 'pembayaran'])
            ->whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            });

        // Bookings for the selected period
        $bookings = (clone $query)
            ->whereBetween('tanggal_booking', [$startDate, $endDate])
            ->get();

        $totalBookingsPaid = $bookings->whereIn('status', ['paid', 'completed', 'confirmed', 'dp_paid', 'dibayar', 'dikonfirmasi', 'selesai'])->count();
        $totalPendapatan = $bookings->whereIn('status', ['paid', 'completed', 'confirmed', 'dp_paid', 'dibayar', 'dikonfirmasi', 'selesai'])->sum('total_harga');

        $stats = [
            'totalBookingsPaid' => $totalBookingsPaid,
            'totalPendapatan' => $totalPendapatan,
        ];

        // Rekap Per Bulan (Groups by Year-Month)
        $rekapBulan = $bookings->whereIn('status', ['paid', 'completed', 'confirmed', 'dp_paid', 'dibayar', 'dikonfirmasi', 'selesai'])
            ->groupBy(function($date) {
                return Carbon::parse($date->tanggal_booking)->format('F Y');
            })->map(function ($row) {
                return [
                    'bulan' => $row->first()->tanggal_booking ? Carbon::parse($row->first()->tanggal_booking)->format('F Y') : '-',
                    'jumlah_booking' => $row->count(),
                    'pendapatan' => $row->sum('total_harga'),
                ];
            })->values();

        // Rekap Per Lapangan
        $rekapLapangan = $bookings->whereIn('status', ['paid', 'completed', 'confirmed', 'dp_paid', 'dibayar', 'dikonfirmasi', 'selesai'])
            ->groupBy('lapangan_id')
            ->map(function ($row) {
                $lapangan = $row->first()->lapangan;
                return [
                    'nama_lapangan' => $lapangan->name ?? 'N/A',
                    'jenis' => $lapangan->type ?? 'N/A',
                    'jumlah_booking' => $row->count(),
                    'pendapatan' => $row->sum('total_harga'),
                ];
            })->values();

        return view('owner.laporan.index', compact('bookings', 'stats', 'rekapBulan', 'rekapLapangan', 'startDate', 'endDate'));
    }

    public function exportPdf(Request $request)
    {
        $ownerId = Auth::id();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $bookings = Booking::with(['lapangan', 'user'])
            ->whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->whereBetween('tanggal_booking', [$startDate, $endDate])
            ->get();

        $totalBookings = $bookings->count();
        $totalPendapatan = $bookings->whereIn('status', ['dibayar', 'dikonfirmasi', 'selesai', 'paid', 'completed', 'payment_verified', 'full_payment_submitted', 'dp_paid'])->sum('total_harga');

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('laporan_pdf', compact('bookings', 'totalBookings', 'totalPendapatan', 'startDate', 'endDate'));

        $filename = 'laporan-booking-'.$startDate.'_to_'.$endDate.'.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $ownerId = Auth::id();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $bookings = Booking::with(['lapangan', 'user'])
            ->whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->whereBetween('tanggal_booking', [$startDate, $endDate])
            ->get();

        $filename = 'laporan-booking-'.$startDate.'_to_'.$endDate.'.xlsx';

        return Excel::download(new BookingsExport($bookings), $filename);
    }
}
