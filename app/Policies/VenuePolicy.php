<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venue;

class VenuePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPartner() || $user->isSuperAdmin();
    }

    public function view(User $user, Venue $venue): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isPartner() && $venue->partner?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isPartner() && $user->partnerProfile?->status === 'approved';
    }

    public function update(User $user, Venue $venue): bool
    {
        return $user->isPartner() && $venue->partner?->user_id === $user->id;
    }

    public function delete(User $user, Venue $venue): bool
    {
        return $user->isPartner() && $venue->partner?->user_id === $user->id;
    }

    public function manageImages(User $user, Venue $venue): bool
    {
        return $user->isPartner() && $venue->partner?->user_id === $user->id;
    }

    public function approve(User $user, Venue $venue): bool
    {
        return $user->isSuperAdmin();
    }
}
