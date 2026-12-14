<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;
use App\Support\BookingViewPresenter;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $customerCount = User::query()->where('role', 'customer')->count();
        $partnerCount = PartnerProfile::query()->where('status', 'approved')->count();
        $activeVenueCount = Venue::publiclyVisible()->count();
        $totalBookingsCount = Booking::query()->count();
        $pendingPaymentsCount = Payment::query()->where('status', 'pending_verification')->count();
        $pendingPartnersCount = PartnerProfile::query()->where('status', 'pending')->count();
        $pendingVenuesCount = Venue::query()->where('status', 'pending')->count();
        $verifiedRevenue = (float) Payment::query()->where('status', 'verified')->sum('amount');

        $recentBookings = Booking::query()
            ->with(['customer', 'venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Booking $b): array => BookingViewPresenter::present($b))
            ->all();

        $pendingPayments = Payment::query()
            ->where('status', 'pending_verification')
            ->with(['booking.customer', 'booking.venue'])
            ->latest('uploaded_at')
            ->take(5)
            ->get();

        return view('pages.admin.overview', [
            'stats' => [
                'customers' => $customerCount,
                'partners' => $partnerCount,
                'active_venues' => $activeVenueCount,
                'total_bookings' => $totalBookingsCount,
                'pending_payments' => $pendingPaymentsCount,
                'pending_partners' => $pendingPartnersCount,
                'pending_venues' => $pendingVenuesCount,
                'verified_revenue' => $verifiedRevenue,
            ],
            'recentBookings' => $recentBookings,
            'pendingPayments' => $pendingPayments,
        ]);
    }
}
