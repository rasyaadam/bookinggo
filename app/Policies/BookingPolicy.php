<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Booking $booking): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'owner') {
            return $user->id === $booking->lapangan->owner_id;
        }

        // Pelanggan can only view their own bookings
        return $user->id === $booking->user_id;
    }

    /**
     * Determine whether the user can pay for the booking.
     */
    public function pay(User $user, Booking $booking): bool
    {
        // User must be the one who created the booking
        // Booking status must be 'confirmed'
        // Payment status must be 'unpaid'
        return $user->id === $booking->user_id &&
               $booking->status_booking === 'confirmed' &&
               $booking->status_pembayaran === 'unpaid';
    }

    /**
     * Determine whether the user can confirm payment for the booking.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function confirmPayment(User $user, Booking $booking)
    {
        // Super Admin can confirm any payment
        if ($user->role === 'admin') {
            return true;
        }

        // Owner can confirm payment only for bookings of their own lapangans
        if ($user->role === 'owner') {
            return $user->id === $booking->lapangan->owner_id
                        ? Response::allow()
                        : Response::deny('Anda tidak memiliki izin untuk mengkonfirmasi pembayaran booking ini.');
        }

        return false;
    }

    /**
     * Determine whether the user can verify payment for the booking (for owner).
     */
    public function verifyPayment(User $user, Booking $booking): bool
    {
        // Only owner can verify payments for their own lapangans
        // And only if the payment status is 'waiting'
        return $user->role === 'owner' &&
               $user->id === $booking->lapangan->owner_id &&
               $booking->status_pembayaran === 'waiting';
    }
}
