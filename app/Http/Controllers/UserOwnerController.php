<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserOwnerController extends Controller
{
    public function show(User $owner)
    {
        // Ensure the user is an owner
        if ($owner->role !== 'owner') {
            abort(404);
        }

        $lapangans = $owner->lapangans()
            ->approved()
            ->withCount('bookings')
            ->get();

        $total_bookings = $owner->bookings()->where('bookings.status', 'paid')->count();

        return view('owner.profile', compact('owner', 'lapangans', 'total_bookings'));
    }
}
