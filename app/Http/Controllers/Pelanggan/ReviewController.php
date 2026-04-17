<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Lapangan $lapangan)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:2000',
        ]);

        $user = Auth::user();

        // Authorization Check:
        // 1. Check if the user has a completed booking for this lapangan.
        $hasCompletedBooking = Booking::where('user_id', $user->id)
            ->where('lapangan_id', $lapangan->id)
            // Assuming 'paid' or 'confirmed' status means the booking is complete and reviewable
            ->whereIn('status', ['paid', 'confirmed'])
            ->exists();

        if (! $hasCompletedBooking) {
            return back()->with('error', 'Anda hanya bisa memberikan ulasan untuk lapangan yang sudah pernah Anda booking.');
        }

        // 2. Check if the user has already reviewed this lapangan.
        $hasAlreadyReviewed = Review::where('user_id', $user->id)
            ->where('lapangan_id', $lapangan->id)
            ->whereNull('parent_id') // Ensure it's a top-level review, not a reply
            ->exists();

        if ($hasAlreadyReviewed) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk lapangan ini.');
        }

        // Create the review
        Review::create([
            'user_id' => $user->id,
            'lapangan_id' => $lapangan->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'parent_id' => null, // This is a top-level review
        ]);

        return redirect()->route('lapangan.show', $lapangan)->with('success', 'Ulasan Anda berhasil dikirim!');
    }

    /**
     * Store a newly created reply in storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reply(Request $request, Review $review)
    {
        $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        // Authorization: Ensure the authenticated user is the owner of the lapangan
        if (Auth::id() !== $review->lapangan->owner_id) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membalas ulasan ini.');
        }

        // Create the reply
        Review::create([
            'user_id' => Auth::id(),
            'lapangan_id' => $review->lapangan_id,
            'parent_id' => $review->id,
            'rating' => null, // Replies do not have a rating
            'comment' => $request->comment,
        ]);

        return redirect()->route('lapangan.show', $review->lapangan)->with('success', 'Balasan Anda berhasil dikirim!');
    }
}
