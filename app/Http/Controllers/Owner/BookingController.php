<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Carbon\Carbon; // Import Carbon
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingRejectedNotification;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings for the authenticated owner's lapangans.
     */
    public function index()
    {
        $ownerId = Auth::id();
        $lapanganIds = Lapangan::where('owner_id', $ownerId)->pluck('id');

        // Ambil booking yang sah (sudah bayar/konfirmasi), hindari menampilkan pending_payment yang belum jelas
        $bookings = Booking::whereIn('lapangan_id', $lapanganIds)
            ->whereNotIn('status', ['pending_payment'])
            ->with(['user', 'lapangan'])
            ->latest()
            ->paginate(10);

        return view('owner.bookings.index', compact('bookings'));
    }

    /**
     * Menyimpan data booking offline yang dilakukan oleh owner.
     */
    public function storeOffline(Request $request)
    {
        $validated = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangans,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jadwal_id' => ['required', 'array', 'min:1'],
            'customer_name_offline' => ['required', 'string', 'max:255'],
            'customer_phone_offline' => ['nullable', 'string', 'max:20'],
        ]);

        $lapangan = Lapangan::findOrFail($validated['lapangan_id']);
        
        // Pastikan owner adalah pemilik lapangan ini
        if ($lapangan->owner_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke lapangan ini.');
        }

        $selectedDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');
        $processedSlots = collect();
        $totalHarga = 0;

        // Proses setiap slot yang dipilih
        foreach ($validated['jadwal_id'] as $slotIdString) {
            $parts = explode('_', $slotIdString);
            if (count($parts) !== 2) continue;

            $origId = $parts[0]; // ID dari tabel jadwals
            $timeStr = $parts[1]; // Format jam (misal 0800)

            $jamMulai = Carbon::parse(substr($timeStr, 0, 2) . ':' . substr($timeStr, 2, 2));
            $jamSelesai = $jamMulai->copy()->addMinutes(60);

            $originalJadwal = \App\Models\Jadwal::find($origId);
            if (!$originalJadwal) continue;

            $hourlyRate = (float) ($originalJadwal->harga_per_jam ?? $lapangan->price_per_hour);
            $totalHarga += $hourlyRate;

            $processedSlots->push([
                'jam_mulai' => $jamMulai->format('H:i:s'),
                'jam_selesai' => $jamSelesai->format('H:i:s'),
            ]);
        }

        if ($processedSlots->isEmpty()) {
            return back()->with('error', 'Slot waktu tidak valid.')->withInput();
        }

        // Urutkan slot untuk mendapatkan jam mulai awal dan jam selesai akhir
        $processedSlots = $processedSlots->sortBy('jam_mulai');

        // Validasi urutan (sequential)
        if ($processedSlots->count() > 1) {
            $slotsArray = $processedSlots->values()->all();
            for ($i = 0; $i < count($slotsArray) - 1; $i++) {
                if ($slotsArray[$i]['jam_selesai'] !== $slotsArray[$i+1]['jam_mulai']) {
                    return back()->with('error', 'Pilihan jam harus berurutan dan tidak boleh ada jeda.')->withInput();
                }
            }
        }

        $finalJamMulai = $processedSlots->first()['jam_mulai'];
        $finalJamSelesai = $processedSlots->last()['jam_selesai'];

        // Cek ketersediaan slot sekali lagi untuk menghindari double booking
        $isBooked = Booking::where('lapangan_id', $lapangan->id)
            ->where('tanggal_booking', $selectedDate)
            ->where('jam_selesai', '>', $finalJamMulai)
            ->where('jam_mulai', '<', $finalJamSelesai)
            ->whereIn('status', ['payment_submitted', 'payment_verified', 'paid', 'dp_paid', 'completed', 'confirmed'])
            ->exists();

        if ($isBooked) {
            return back()->with('error', 'Maaf, slot ini baru saja dibooking oleh orang lain.')->withInput();
        }

        DB::beginTransaction();
        try {
            // Buat data booking dengan tipe offline
            $booking = Booking::create([
                'user_id' => Auth::id(), // Owner sebagai pembuat booking
                'lapangan_id' => $lapangan->id,
                'tanggal_booking' => $selectedDate,
                'jam_mulai' => $finalJamMulai,
                'jam_selesai' => $finalJamSelesai,
                'total_harga' => $totalHarga,
                'customer_name_offline' => $validated['customer_name_offline'],
                'customer_phone_offline' => $validated['customer_phone_offline'],
                'booking_type' => 'offline',
                'status' => 'confirmed', // Langsung konfirmasi karena dilakukan oleh owner
            ]);

            DB::commit();
            return redirect()->route('owner.lapangan.index')
                             ->with('success', 'Booking offline atas nama ' . $validated['customer_name_offline'] . ' berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan booking offline: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan booking offline.')->withInput();
        }
    }



    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        $this->checkOwnership($booking);
        
        // Hitung sisa pembayaran
        $remainingAmount = $booking->total_harga - ($booking->dp_paid_amount ?? 0);

        return view('owner.bookings.show', compact('booking', 'remainingAmount'));
    }

    /**
     * Mengkonfirmasi pelunasan sisa pembayaran secara offline (cash).
     */
    public function confirmOfflinePayment(Booking $booking)
    {
        $this->checkOwnership($booking);

        $remainingAmount = $booking->total_harga - ($booking->dp_paid_amount ?? 0);

        if ($remainingAmount <= 0) {
            return redirect()->back()->with('error', 'Booking ini sudah lunas.');
        }

        DB::beginTransaction();
        try {
            // 1. Tambahkan record pembayaran baru (Cash/Offline)
            \App\Models\Pembayaran::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'payment_type' => 'FULL', // Menandakan pelunasan
                'jumlah_bayar' => $remainingAmount,
                'status_pembayaran' => 'diterima',
                'verified_at' => now(),
                'verified_by' => Auth::id(),
            ]);

            // 2. Update status booking menjadi paid
            $booking->update([
                'status' => 'paid',
                'dp_paid_amount' => $booking->total_harga, // Update total yang sudah dibayar
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pelunasan cash sebesar Rp ' . number_format($remainingAmount, 0, ',', '.') . ' berhasil dikonfirmasi!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal konfirmasi pelunasan offline: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem.');
        }
    }

    /**
     * Confirm a pending booking.
     */
    public function confirm(Booking $booking)
    {
        $this->checkOwnership($booking);

        if (! in_array($booking->status, ['pending', 'dibayar'])) {
            return redirect()->route('owner.bookings.index')->with('error', 'Hanya booking yang berstatus pending atau sudah dibayar yang dapat dikonfirmasi.');
        }

        $booking->update([
            'status' => 'dikonfirmasi',
            'status_pembayaran' => 'unpaid',
        ]);

        // Kirim notifikasi ke pelanggan
        $booking->user->notify(new BookingConfirmedNotification($booking));

        return redirect()->route('owner.bookings.show', $booking)->with('success', 'Booking berhasil dikonfirmasi.');
    }

    /**
     * Reject a pending booking.
     */
    public function reject(Request $request, Booking $booking)
    {
        $this->checkOwnership($booking);

        if (! in_array($booking->status, ['pending', 'dibayar'])) {
            return redirect()->route('owner.bookings.index')->with('error', 'Hanya booking yang berstatus pending atau sudah dibayar yang dapat ditolak.');
        }

        // Add a reason if you want to store it, e.g., from a form in the detail view
        // $request->validate(['rejection_reason' => 'required|string|max:255']);
        // $booking->rejection_reason = $request->rejection_reason;

        $booking->update(['status' => 'ditolak']);

        // Kirim notifikasi ke pelanggan
        $reason = $request->input('rejection_reason', 'Tidak ada alasan spesifik.');
        $booking->user->notify(new BookingRejectedNotification($booking, $reason));

        return redirect()->route('owner.bookings.show', $booking)->with('success', 'Booking berhasil ditolak.');
    }

    /**
     * Cancel a booking by owner and trigger refund process.
     */
    public function cancelAndRefund(Request $request, Booking $booking)
    {
        $this->checkOwnership($booking);

        // Validasi: Hanya booking yang sudah ada pembayaran (DP/Lunas) yang bisa di-refund
        // Jika belum ada pembayaran, cukup batalkan saja tanpa refund
        $request->validate([
            'refund_reason' => 'required|string|max:255',
        ]);

        $amountToRefund = $booking->dp_paid_amount ?? 0;

        if ($amountToRefund > 0) {
            // Jika ada uang yang sudah masuk
            $booking->update([
                'status' => 'cancelled_by_owner',
                'refund_status' => 'pending', // Menunggu proses di Midtrans/Manual
                'refund_amount' => $amountToRefund,
                'refund_reason' => $request->refund_reason,
            ]);
            $message = 'Booking berhasil dibatalkan dan pengembalian dana sebesar Rp ' . number_format($amountToRefund, 0, ',', '.') . ' telah diajukan.';
        } else {
            // Jika belum ada uang masuk, cukup batalkan
            $booking->update([
                'status' => 'cancelled_by_owner',
                'refund_reason' => $request->refund_reason,
            ]);
            $message = 'Booking berhasil dibatalkan.';
        }

        // TODO: Integrasi API Refund Midtrans jika diperlukan di sini

        return redirect()->route('owner.bookings.show', $booking)->with('success', $message);
    }

    /**
     * Mark a pending refund as completed.
     */
    public function completeRefund(Booking $booking)
    {
        $this->checkOwnership($booking);

        if ($booking->refund_status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya refund berstatus pending yang dapat diselesaikan.');
        }

        $booking->update([
            'refund_status' => 'success',
            'refund_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Status refund berhasil diperbarui menjadi Selesai.');
    }


    /**
     * Check if the authenticated owner owns the lapangan associated with the booking.
     */
    private function checkOwnership($model)
    {
        $ownerId = Auth::id();
        $lapanganIdToCheck = null;

        if ($model instanceof Booking) {
            $lapanganIdToCheck = $model->lapangan->id;
        } elseif ($model instanceof Lapangan) {
            $lapanganIdToCheck = $model->id;
        } else {
            abort(500, 'Tipe model tidak didukung untuk pengecekan kepemilikan.');
        }

        if ($model->lapangan->owner_id != $ownerId) { // Still use $model->lapangan->owner_id as the source of truth
            abort(403, 'Anda tidak memiliki akses ke sumber daya ini.');
        }
    }
}
