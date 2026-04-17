<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Models\User;
use App\Jobs\CancelUnpaidBookingJob;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingService
{
    /**
     * Create a new booking.
     *
     * @throws \Exception
     */
    public function createBooking(array $data, User $user, float $totalHarga): Booking
    {
        $lapangan = Lapangan::findOrFail($data['lapangan_id']);
        
        // Memastikan apakah jadwal_id kosong atau bernilai null saat dipassing,
        // (contohnya full booking satu lapangan). Jika ada, ambil jadwalnya.
        $jadwal = null;
        if (!empty($data['jadwal_id'])) {
            $jadwal = Jadwal::findOrFail($data['jadwal_id']);

            if ($jadwal->lapangan_id !== $lapangan->id) {
                throw new \Exception('Jadwal tidak sesuai dengan lapangan yang dipilih.');
            }

            if ($jadwal->status !== 'aktif') {
                throw new \Exception('Jadwal ini tidak aktif dan tidak bisa dibooking.');
            }
        }

        if ($lapangan->status === 'nonaktif') {
            throw new \Exception('Lapangan sedang tidak aktif dan tidak bisa dibooking.');
        }

        // Removed durasiJam and totalHarga calculation, now received as parameter
        if ($totalHarga <= 0) {
            throw new \Exception('Total harga booking harus lebih dari 0.');
        }

        // Calculate down payment amount as 50% of the total price
        $downPaymentAmount = $totalHarga * 0.50;

        return DB::transaction(function () use ($data, $user, $lapangan, $jadwal, $totalHarga, $downPaymentAmount) {
            $isBooked = $this->isJadwalBooked(
                $data['lapangan_id'],
                $data['tanggal_booking'],
                $data['jam_mulai'],
                $data['jam_selesai']
            );

            if ($isBooked) {
                throw new \Exception('Jadwal ini sudah dibooking pada tanggal dan jam tersebut. Silakan pilih jadwal lain.');
            }

            $booking = Booking::create([
                'user_id' => $user->id,
                'lapangan_id' => $lapangan->id,
                'jadwal_id' => $jadwal ? $jadwal->id : null,
                'tanggal_booking' => $data['tanggal_booking'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'total_harga' => $totalHarga,
                'down_payment_amount' => $downPaymentAmount, // Set the down payment amount
                'dp_amount' => 0, // Initialize to 0, will be updated upon DP payment
                'dp_paid_amount' => 0, // Initialize to 0, will be updated upon DP payment
                'status' => 'pending_payment', // Initial status: awaiting down payment
            ]);

            // Notify customer & owner (WhatsApp)
            // Logika notifikasi sebaiknya dipindahkan ke Controller atau Event Listener
            // agar tidak menyebabkan error di Webhook Midtrans yang tidak memiliki session.
            try {
                // Biarkan logika notifikasi di sini hanya untuk log saja
                Log::info('Booking berhasil dibuat', ['booking_id' => $booking->id]);
            } catch (\Exception $e) {
                Log::error('Error logging new booking: ' . $e->getMessage());
            }

            // Jadwalkan job untuk membatalkan booking secara otomatis jika pembayaran tidak kunjung dilakukan
            dispatch(new CancelUnpaidBookingJob($booking->id))->delay(now()->addMinutes(10));

            return $booking;
        });
    }

    /**
     * Helper to check if a specific time slot is already booked.
     * Uses pessimistic locking to prevent race conditions.
     */
    private function isJadwalBooked($lapanganId, $bookingDate, $startTime, $endTime): bool
    {
        // Statuses that should block a time slot
        $blockingStatuses = [
            'pending_payment', // Awaiting DP
            'payment_submitted', // Payment in progress
            'payment_verified', // DP verified or full payment verified
            'full_payment_submitted', // Full payment in progress
            'paid', // Full payment made
            'dp_paid', // Down payment made, slot confirmed
            'completed' // Booking session completed
        ];

        return Booking::where('lapangan_id', $lapanganId)
            ->where('tanggal_booking', $bookingDate)
            ->where('jam_selesai', '>', $startTime)
            ->where('jam_mulai', '<', $endTime)
            ->whereIn('status', $blockingStatuses)
            ->lockForUpdate() // Pessimistic lock
            ->exists();
    }
}
