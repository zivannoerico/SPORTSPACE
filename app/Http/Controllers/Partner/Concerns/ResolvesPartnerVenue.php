<?php

namespace App\Http\Controllers\Partner\Concerns;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait ResolvesPartnerVenue
{
    /**
     * Resolve the partner's venues and currently selected venue (via ?venue_id=).
     *
     * @return array{venues: Collection<int, Venue>, activeVenue: ?Venue}
     */
    protected function resolvePartnerVenues(Request $request, array $with = []): array
    {
        $profile = $request->user()->partnerProfile;

        if (! $profile) {
            return ['venues' => collect(), 'activeVenue' => null];
        }

        $query = $profile->venues()->latest();
        if (! empty($with)) {
            $query->with($with);
        }

        $venues = $query->get();

        $requestedId = $request->integer('venue_id');
        $activeVenue = $requestedId
            ? $venues->firstWhere('id', $requestedId)
            : ($venues->firstWhere('status', 'approved') ?? $venues->first());

        return [
            'venues' => $venues,
            'activeVenue' => $activeVenue,
        ];
    }
}
