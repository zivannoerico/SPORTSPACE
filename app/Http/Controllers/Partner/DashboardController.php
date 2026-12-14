<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Support\BookingViewPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('partnerProfile.venues.images');
        $profile = $user->partnerProfile;
        $venues = $profile?->venues ?? collect();
        $venueIds = $venues->pluck('id')->all();

        $courtCount = $venueIds !== []
            ? Court::query()->whereIn('venue_id', $venueIds)->count()
            : 0;

        $totalBookingsCount = $venueIds !== []
            ? Booking::query()->whereIn('venue_id', $venueIds)->count()
            : 0;

        $pendingVerificationCount = $venueIds !== []
            ? Booking::query()->whereIn('venue_id', $venueIds)->where('status', 'pending_verification')->count()
            : 0;

        $verifiedRevenue = $venueIds !== []
            ? (float) Payment::query()
                ->where('status', 'verified')
                ->whereHas('booking', fn ($q) => $q->whereIn('venue_id', $venueIds))
                ->sum('amount')
            : 0.0;

        $recentBookings = $venueIds !== []
            ? Booking::query()
                ->whereIn('venue_id', $venueIds)
                ->with(['customer', 'venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
                ->latest()
                ->take(5)
                ->get()
                ->map(fn (Booking $b): array => BookingViewPresenter::present($b))
                ->all()
            : [];

        return view('pages.partner.overview', [
            'user' => $user,
            'profile' => $profile,
            'venues' => $venues,
            'stats' => [
                'venues' => $venues->count(),
                'courts' => $courtCount,
                'total_bookings' => $totalBookingsCount,
                'pending_verification' => $pendingVerificationCount,
                'verified_revenue' => $verifiedRevenue,
            ],
            'recentBookings' => $recentBookings,
        ]);
    }
}
