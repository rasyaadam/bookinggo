<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Display a list of the authenticated user's bookings.
     */
    public function myBookings()
    {
        $user = Auth::user();
        $bookings = Booking::where('user_id', $user->id)
            ->with(['lapangan', 'jadwal'])
            ->latest()
            ->get();

        return view('booking.my-booking', compact('bookings'));
    }

    /**
     * Show the form for uploading payment proof for a specific booking.
     */
    public function showUploadProofForm(Booking $booking)
    {
        // Policy check: Ensure booking belongs to authenticated user
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        // Only allow upload for pending bookings
        if ($booking->status !== 'pending') {
            return redirect()->route('booking.myBookings')->with('error', 'Bukti pembayaran hanya bisa diupload untuk booking berstatus pending.');
        }

        return view('booking.upload-bukti', compact('booking'));
    }

    /**
     * Handle the upload of payment proof for a specific booking.
     */
    public function uploadProof(Request $request, Booking $booking)
    {
        // Policy check: Ensure booking belongs to authenticated user
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        // Only allow upload for pending bookings
        if ($booking->status !== 'pending') {
            return redirect()->route('booking.myBookings')->with('error', 'Bukti pembayaran hanya bisa diupload untuk booking berstatus pending.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'metode_pembayaran' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Delete old proof if exists
            if ($booking->bukti_pembayaran) {
                Storage::disk('public')->delete($booking->bukti_pembayaran);
            }

            $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

            $booking->update([
                'bukti_pembayaran' => $path,
                'metode_pembayaran' => $request->metode_pembayaran,
                'waktu_pembayaran' => Carbon::now(),
            ]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal mengupload bukti pembayaran: '.$e->getMessage())->withInput();
        }

        return redirect()->route('booking.myBookings')->with('success', 'Bukti pembayaran berhasil diupload. Menunggu konfirmasi admin/owner.');
    }

    /**
     * Confirm payment for a specific booking (Admin/Owner action).
     */
    public function confirmPayment(Request $request, Booking $booking)
    {
        // Policy check: Admin can confirm any. Owner can confirm only for their lapangan.
        $this->authorize('confirmPayment', $booking);

        if ($booking->status !== 'pending' || ! $booking->bukti_pembayaran) {
            return back()->with('error', 'Booking tidak dalam status pending atau bukti pembayaran belum diupload.');
        }

        $booking->update(['status' => 'dibayar']);

        // Redirect based on user role
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.bookings.index')->with('success', 'Pembayaran booking berhasil dikonfirmasi.');
        } elseif (Auth::user()->role === 'owner') {
            return redirect()->route('owner.bookings.index')->with('success', 'Pembayaran booking berhasil dikonfirmasi.');
        }

        return back()->with('success', 'Pembayaran booking berhasil dikonfirmasi.');
    }
}
