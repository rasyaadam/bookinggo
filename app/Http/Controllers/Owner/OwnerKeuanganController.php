<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
// use App\Models\Pembayaran; // Pembayaran model is used but not strictly needed for filtering if confirmed status is in Booking
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon; // Import Carbon for date manipulation

class OwnerKeuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ownerId = Auth::id();

        // Ambil semua data booking (online & offline) untuk lapangan milik owner
        $bookings = Booking::whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->whereIn('status', ['paid', 'completed']) // Sertakan status valid yang berarti sudah dibayar/selesai
            ->with(['pembayaran', 'lapangan'])
            ->get();

        $transactions = collect();

        foreach ($bookings as $booking) {
            $sumber = $booking->booking_type === 'offline' ? 'Offline' : 'Online';
            
            // Hitung total bayar berdasarkan record pembayaran,
            // Jika tidak ada (misal offline manual tanpa insert ke tabel pembayaran), gunakan dp_paid_amount atau total_harga
            $jumlahBayar = $booking->pembayaran->sum('jumlah_bayar');
            if ($jumlahBayar == 0) {
                $jumlahBayar = $booking->dp_paid_amount > 0 ? $booking->dp_paid_amount : $booking->total_harga;
            }

            $transactions->push([
                'id' => 'B' . $booking->id,
                'tanggal' => $booking->tanggal_booking ? Carbon::parse($booking->tanggal_booking)->toDateString() : ($booking->created_at ? $booking->created_at->toDateString() : null),
                'deskripsi' => 'Booking Lapangan: ' . ($booking->lapangan->name ?? 'N/A') . ' (' . $sumber . ')',
                'sumber' => $sumber,
                'jumlah' => $jumlahBayar,
                'status_pembayaran' => $booking->status,
            ]);
        }

        // Urutkan transaksi berdasarkan tanggal (terbaru dulu)
        $transactions = $transactions->filter(function($t) { return !empty($t['tanggal']); })->sortByDesc('tanggal');

        // Total pendapatan
        $totalPendapatan = $transactions->sum('jumlah');

        // Pendapatan bulan ini
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $pendapatanBulanIni = $transactions->filter(function ($transaction) use ($bulanIni, $tahunIni) {
            $transactionDate = Carbon::parse($transaction['tanggal']);
            return $transactionDate->month == $bulanIni && $transactionDate->year == $tahunIni;
        })->sum('jumlah');

        // Pendapatan hari ini
        $hariIni = Carbon::today();
        $pendapatanHariIni = $transactions->filter(function ($transaction) use ($hariIni) {
            $transactionDate = Carbon::parse($transaction['tanggal']);
            return $transactionDate->isSameDay($hariIni);
        })->sum('jumlah');
        
        // Pagination manual
        $perPage = 10;
        $page = request()->get('page', 1);
        $paginatedTransactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $transactions->forPage($page, $perPage),
            $transactions->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        
        return view('owner.keuangan.index', [
            'totalPendapatan' => $totalPendapatan,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'pendapatanHariIni' => $pendapatanHariIni,
            'transactions' => $paginatedTransactions,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
