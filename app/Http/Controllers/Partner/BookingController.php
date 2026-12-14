<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\BookingViewPresenter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $venues = $request->user()->partnerProfile?->venues()->orderBy('name')->get() ?? collect();
        $venueIds = $venues->pluck('id')->all();

        $selectedVenueId = $request->query('venue_id');
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $query = Booking::query()
            ->whereIn('venue_id', $venueIds !== [] ? $venueIds : [0])
            ->with(['customer', 'venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
            ->latest();

        if ($selectedVenueId !== null && $selectedVenueId !== '' && in_array((int) $selectedVenueId, $venueIds, true)) {
            $query->where('venue_id', (int) $selectedVenueId);
        }

        if ($status !== '' && $status !== 'semua') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $like = '%' . $search . '%';
                $builder->where('booking_code', 'like', $like)
                    ->orWhereHas('customer', fn (Builder $cq) => $cq->where('name', 'like', $like));
            });
        }

        $paginator = $query->paginate(15)->withQueryString();

        return view('pages.partner.bookings', [
            'venues' => $venues,
            'bookings' => $paginator->getCollection()->map(fn (Booking $b): array => BookingViewPresenter::present($b))->all(),
            'paginator' => $paginator,
            'filters' => [
                'venue_id' => $selectedVenueId,
                'status' => $status,
                'q' => $search,
            ],
        ]);
    }
}
