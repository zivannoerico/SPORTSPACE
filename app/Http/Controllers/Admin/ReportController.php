<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Venue;
use App\Support\BookingViewPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $venueId = $request->query('venue_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $bookingQuery = Booking::query()
            ->with(['customer', 'venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
            ->latest('booking_date')
            ->latest('id');

        if ($venueId !== null && $venueId !== '') {
            $bookingQuery->where('venue_id', (int) $venueId);
        }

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

        $verifiedRevenue = (float) Payment::query()
            ->where('status', 'verified')
            ->whereHas('booking', function ($q) use ($venueId, $status, $startDate, $endDate): void {
                if ($venueId !== null && $venueId !== '') {
                    $q->where('venue_id', (int) $venueId);
                }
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
            ->sum('amount');

        $paginator = $bookingQuery->paginate(15)->withQueryString();

        return view('pages.admin.reports', [
            'venues' => Venue::query()->orderBy('name')->get(['id', 'name']),
            'bookings' => $paginator->getCollection()->map(fn (Booking $b): array => BookingViewPresenter::present($b))->all(),
            'paginator' => $paginator,
            'summary' => [
                'total_bookings' => $totalBookings,
                'confirmed_bookings' => $confirmedBookings,
                'verified_revenue' => $verifiedRevenue,
            ],
            'filters' => [
                'venue_id' => $venueId,
                'status' => $status,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }
}
