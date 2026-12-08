<?php

namespace App\Services;

use App\Models\PartnerProfile;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Facades\DB;

class ApprovalService
{
    public function approvePartner(PartnerProfile $profile, User $admin): PartnerProfile
    {
        return DB::transaction(function () use ($profile, $admin): PartnerProfile {
            $profile->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $profile->fresh();
        });
    }

    public function rejectPartner(PartnerProfile $profile, User $admin, string $reason): PartnerProfile
    {
        return DB::transaction(function () use ($profile, $admin, $reason): PartnerProfile {
            $profile->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $profile->fresh();
        });
    }

    public function approveVenue(Venue $venue, User $admin): Venue
    {
        return DB::transaction(function () use ($venue, $admin): Venue {
            $venue->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $venue->fresh();
        });
    }

    public function rejectVenue(Venue $venue, User $admin, string $reason): Venue
    {
        return DB::transaction(function () use ($venue, $admin, $reason): Venue {
            $venue->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $venue->fresh();
        });
    }
}
