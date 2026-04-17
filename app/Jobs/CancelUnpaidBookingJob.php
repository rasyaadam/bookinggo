<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB; // Diperlukan untuk transaction
use Illuminate\Support\Facades\Log; // Opsional, untuk logging error

class CancelUnpaidBookingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingId;

    /**
     * Create a new job instance.
     *
     * @param  int  $bookingId
     * @return void
     */
    public function __construct(int $bookingId)
    {
        $this->bookingId = $bookingId;
    }

    /**
     * Execute the job.
     * Membatalkan booking jika pembayaran belum dilakukan dalam batas waktu yang ditentukan.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            // Cari booking berdasarkan ID
            $booking = Booking::findOrFail($this->bookingId);

            // Periksa apakah status booking masih 'pending_payment'
            // Ini penting agar job tidak membatalkan booking yang sudah dibayar atau dibatalkan secara manual sebelumnya
            if ($booking->status === 'pending_payment') {
                DB::transaction(function () use ($booking) {
                    // Batalkan booking
                    $booking->status = 'cancelled';
                    // Bebaskan slot jadwal terkait dengan mengosongkan jadwal_id
                    $booking->jadwal_id = null;
                    $booking->save();
                });

                Log::info("Booking ID {$this->bookingId} dibatalkan secara otomatis karena pembayaran belum diterima.");
            } else {
                // Jika status bukan 'pending_payment', abaikan job ini
                Log::info("Booking ID {$this->bookingId} tidak dibatalkan otomatis karena statusnya bukan 'pending_payment'. Status saat ini: {$booking->status}");
            }
        } catch (\Exception $e) {
            // Log error jika terjadi masalah saat memproses job
            Log::error("Gagal membatalkan booking ID {$this->bookingId} secara otomatis: " . $e->getMessage());
            // Anda mungkin ingin mengimplementasikan logika retry di sini jika diperlukan
        }
    }
}
