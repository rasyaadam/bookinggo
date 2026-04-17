<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReviewPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can reply to the given review.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function reply(User $user, Review $review)
    {
        // Only the owner of the lapangan can reply to a review for their lapangan.
        return $user->id === $review->lapangan->owner_id;
    }
}
