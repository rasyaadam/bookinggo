<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateBookingStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:update-statuses'; // Changed signature for clarity

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates confirmed bookings to "selesai" if their end time has passed.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for bookings to mark as "selesai"...');

        $updatedCount = 0;
        // Find bookings that are 'paid' and whose end time has passed
        $bookings = Booking::where('status', 'paid')
            ->where(function ($query) {
                $query->whereDate('tanggal_booking', '<', Carbon::today())
                    ->orWhere(function ($query) {
                        $query->whereDate('tanggal_booking', '=', Carbon::today())
                            ->whereTime('jam_selesai', '<=', Carbon::now()->format('H:i:s'));
                    });
            })
            ->get();

        foreach ($bookings as $booking) {
            $booking->status = 'selesai';
            $booking->save();
            $updatedCount++;
            $this->line("Booking #{$booking->id} for Lapangan #{$booking->lapangan_id} on {$booking->tanggal_booking} {$booking->jam_mulai}-{$booking->jam_selesai} marked as 'selesai'.");
        }

        if ($updatedCount > 0) {
            $this->info("{$updatedCount} booking(s) marked as 'selesai'.");
        } else {
            $this->info('No bookings found to mark as "selesai".');
        }

        $this->info('Booking status update complete.');
    }
}
