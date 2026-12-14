<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Support\BookingViewPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $venues = $request->user()->partnerProfile?->venues()->orderBy('name')->get() ?? collect();
        $venueIds = $venues->pluck('id')->all();

        $selectedVenueId = $request->query('venue_id');
        $status = (string) $request->query('status', 'semua');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $scopedVenueIds = $venueIds;
        if ($selectedVenueId !== null && $selectedVenueId !== '' && in_array((int) $selectedVenueId, $venueIds, true)) {
            $scopedVenueIds = [(int) $selectedVenueId];
        }

        $bookingQuery = Booking::query()
            ->whereIn('venue_id', $scopedVenueIds !== [] ? $scopedVenueIds : [0])
            ->with(['customer', 'venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
            ->latest('booking_date')
            ->latest('id');

        if ($status !== '' && $status !== 'semua') {
            $bookingQuery->where('status', $status);
        }

        if ($startDate) {
            $bookingQuery->whereDate('booking_date', '>=', $startDate);
        }

        if ($endDate) {
            $bookingQuery->whereDate('booking_date', '<=', $endDate);
        }

        $totalBookings = (clone $bookingQuery)->count();
        $confirmedBookings = (clone $bookingQuery)->whereIn('status', ['confirmed', 'completed'])->count();

        $verifiedRevenue = $scopedVenueIds !== []
            ? (float) Payment::query()
                ->where('status', 'verified')
                ->whereHas('booking', function ($q) use ($scopedVenueIds, $startDate, $endDate, $status): void {
                    $q->whereIn('venue_id', $scopedVenueIds);
                    if ($status !== '' && $status !== 'semua') {
                        $q->where('status', $status);
                    }
                    if ($startDate) {
                        $q->whereDate('booking_date', '>=', $startDate);
                    }
                    if ($endDate) {
                        $q->whereDate('booking_date', '<=', $endDate);
                    }
                })
                ->sum('amount')
            : 0.0;

        $paginator = $bookingQuery->paginate(15)->withQueryString();

        return view('pages.partner.reports', [
            'venues' => $venues,
            'bookings' => $paginator->getCollection()->map(fn (Booking $b): array => BookingViewPresenter::present($b))->all(),
            'paginator' => $paginator,
            'summary' => [
                'total_bookings' => $totalBookings,
                'confirmed_bookings' => $confirmedBookings,
                'verified_revenue' => $verifiedRevenue,
            ],
            'filters' => [
                'venue_id' => $selectedVenueId,
                'status' => $status,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }
}
