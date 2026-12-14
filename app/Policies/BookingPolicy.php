<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isCustomer()) {
            return $booking->customer_id === $user->id;
        }

        if ($user->isPartner()) {
            return $booking->venue?->partner?->user_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    public function uploadProof(User $user, Booking $booking): bool
    {
        return $user->isCustomer()
            && $booking->customer_id === $user->id
            && in_array($booking->status, ['pending_payment', 'rejected'], true);
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isCustomer()
            && $booking->customer_id === $user->id
            && in_array($booking->status, ['pending_payment', 'confirmed'], true);
    }
}
