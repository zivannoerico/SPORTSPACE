<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Booking $booking): bool
    {
        return $user->isCustomer()
            && $booking->customer_id === $user->id
            && $booking->status === 'completed'
            && ! $booking->review()->exists();
    }

    public function update(User $user, Review $review): bool
    {
        return $user->isCustomer() && $review->customer_id === $user->id;
    }
}
