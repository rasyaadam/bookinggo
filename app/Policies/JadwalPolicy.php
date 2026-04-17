<?php

namespace App\Policies;

use App\Models\Jadwal;
use App\Models\User;

class JadwalPolicy
{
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
    public function view(User $user, Jadwal $jadwal): bool
    {
        return $this->manage($user, $jadwal);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'owner'; // Only owner can create jadwal
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Jadwal $jadwal): bool
    {
        return $this->manage($user, $jadwal);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Jadwal $jadwal): bool
    {
        return $this->manage($user, $jadwal);
    }

    /**
     * Determine whether the user can manage the model.
     *
     * @return bool
     */
    public function manage(User $user, Jadwal $jadwal)
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'owner') {
            return $user->id === $jadwal->lapangan->owner_id;
        }

        return false;
    }
}
