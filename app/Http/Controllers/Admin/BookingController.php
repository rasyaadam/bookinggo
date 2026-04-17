<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'owner')
            ->withCount('lapangans')
            ->withCount(['bookings' => function($q) use ($request) {
                // Filter by date
                if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
                    $q->whereBetween('tanggal_booking', [$request->tgl_mulai, $request->tgl_selesai]);
                } elseif ($request->filled('tgl_mulai')) {
                    $q->whereDate('tanggal_booking', '>=', $request->tgl_mulai);
                } elseif ($request->filled('tgl_selesai')) {
                    $q->whereDate('tanggal_booking', '<=', $request->tgl_selesai);
                }
            }])
            ->withSum(['bookings' => function($q) use ($request) {
                // Only count successful bookings for revenue
                $q->whereIn('bookings.status', ['paid', 'completed', 'confirmed', 'selesai', 'dikonfirmasi']);
                
                if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
                    $q->whereBetween('tanggal_booking', [$request->tgl_mulai, $request->tgl_selesai]);
                } elseif ($request->filled('tgl_mulai')) {
                    $q->whereDate('tanggal_booking', '>=', $request->tgl_mulai);
                } elseif ($request->filled('tgl_selesai')) {
                    $q->whereDate('tanggal_booking', '<=', $request->tgl_selesai);
                }
            }], 'total_harga');

        if ($request->filled('search')) {
            $query->where('id', $request->search); // Assuming search now receives the owner's ID
        }

        $owners = $query->paginate(15);
        $allOwners = User::where('role', 'owner')->orderBy('name')->get();

        return view('admin.bookings.summary', compact('owners', 'allOwners'));
    }

    public function transactions(Request $request)
    {
        $query = Booking::with(['lapangan.owner', 'user'])->latest();

        // Filter berdasarkan Rentang Tanggal (Dua Input Terpisah)
        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('tanggal_booking', [$request->tgl_mulai, $request->tgl_selesai]);
        } elseif ($request->filled('tgl_mulai')) {
            $query->whereDate('tanggal_booking', '>=', $request->tgl_mulai);
        } elseif ($request->filled('tgl_selesai')) {
            $query->whereDate('tanggal_booking', '<=', $request->tgl_selesai);
        }

        // Filter berdasarkan Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);

        return view('admin.bookings.transactions', compact('bookings'));
    }
}
