<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PembayaranPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'owner';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'owner') {
            return $pembayaran->booking->lapangan->owner_id === $user->id;
        }

        // Pelanggan can only view their own payments
        return $pembayaran->booking->user_id === $user->id;
    }

    /**
     * Determine whether the user can verify the payment.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function verify(User $user, Pembayaran $pembayaran)
    {
        // Super admin can verify any payment
        if ($user->role === 'admin') {
            return true;
        }

        // Owner can only verify payments for their own lapangans
        if ($user->role === 'owner') {
            return $pembayaran->booking->lapangan->owner_id === $user->id;
        }

        return false;
    }
}
