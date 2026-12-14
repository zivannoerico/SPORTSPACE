<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\BookingViewPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function overview(Request $request): View
    {
        $user = $request->user();
        $baseQuery = Booking::query()->where('customer_id', $user->id);

        $totalBookings = (clone $baseQuery)->count();
        $upcomingCount = (clone $baseQuery)
            ->where('status', 'confirmed')
            ->whereDate('booking_date', '>=', now(config('app.timezone', 'Asia/Jakarta'))->toDateString())
            ->count();
        $pendingPaymentCount = (clone $baseQuery)->where('status', 'pending_payment')->count();
        $pendingVerificationCount = (clone $baseQuery)->where('status', 'pending_verification')->count();

        $recentModels = (clone $baseQuery)
            ->with(['venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        $sample = require resource_path('data/sample.php');

        return view('pages.customer.overview', [
            'bookings' => $recentModels->map(fn (Booking $b): array => BookingViewPresenter::present($b))->all(),
            'sports' => $sample['sports'],
            'stats' => [
                'total_bookings' => $totalBookings,
                'upcoming' => $upcomingCount,
                'pending_payment' => $pendingPaymentCount,
                'pending_verification' => $pendingVerificationCount,
            ],
        ]);
    }
}
