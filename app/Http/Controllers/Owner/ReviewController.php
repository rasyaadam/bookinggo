<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Review;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the reviews for the owner's lapangans.
     */
    public function index()
    {
        $ownerId = Auth::id();

        // Get all top-level reviews for lapangans owned by this user
        $reviews = Review::with(['user', 'lapangan', 'replies.user'])
            ->whereNull('parent_id')
            ->whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->latest()
            ->paginate(15);

        // Calculate some simple stats
        $totalReviews = Review::whereNull('parent_id')
            ->whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->count();
            
        $averageRating = Review::whereNull('parent_id')
            ->whereHas('lapangan', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->avg('rating') ?? 0;

        return view('owner.reviews.index', compact('reviews', 'totalReviews', 'averageRating'));
    }

    /**
     * Store a newly created reply in storage.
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

        return back()->with('success', 'Balasan Anda berhasil dikirim!');
    }
}
