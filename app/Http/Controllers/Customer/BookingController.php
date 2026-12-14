<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CancelBookingRequest;
use App\Http\Requests\Customer\StoreBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use App\Support\BookingViewPresenter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $query = Booking::query()
            ->where('customer_id', $request->user()->id)
            ->with(['venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
            ->latest();

        if ($status !== '' && $status !== 'semua') {
            $dbStatus = match ($status) {
                'waiting_payment' => 'pending_payment',
                'waiting_verification' => 'pending_verification',
                default => $status,
            };
            $query->where('status', $dbStatus);
        }

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $like = '%' . $search . '%';
                $builder->where('booking_code', 'like', $like)
                    ->orWhereHas('venue', fn (Builder $vq) => $vq->where('name', 'like', $like));
            });
        }

        $paginator = $query->paginate(15)->withQueryString();
        $sample = require resource_path('data/sample.php');

        return view('pages.customer.bookings', [
            'bookings' => $paginator->getCollection()->map(fn (Booking $b): array => BookingViewPresenter::present($b))->all(),
            'paginator' => $paginator,
            'sports' => $sample['sports'],
            'filters' => [
                'status' => $status,
                'q' => $search,
            ],
        ]);
    }

    public function show(string $code): View
    {
        $bookingModel = Booking::query()
            ->where('booking_code', $code)
            ->with(['venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment', 'statusHistories.actor'])
            ->firstOrFail();

        $this->authorize('view', $bookingModel);

        $sample = require resource_path('data/sample.php');

        return view('pages.customer.booking-detail', [
            'booking' => BookingViewPresenter::present($bookingModel),
            'bookingModel' => $bookingModel,
            'sports' => $sample['sports'],
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $this->authorize('create', Booking::class);

        $validated = $request->validated();
        $user = $request->user();

        if ($validated['booking_type'] === 'gym_package') {
            $booking = $this->bookingService->createGymBooking($user, [
                'venue_id' => (int) $validated['venue_id'],
                'gym_package_id' => (int) $validated['gym_package_id'],
                'booking_date' => $validated['booking_date'],
            ]);
        } else {
            $booking = $this->bookingService->createCourtBooking($user, [
                'venue_id' => (int) $validated['venue_id'],
                'court_id' => (int) $validated['court_id'],
                'booking_date' => $validated['booking_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
            ]);
        }

        return redirect()
            ->route('customer.bookings.show', $booking->booking_code)
            ->with('status', 'Reservasi berhasil dibuat. Silakan lakukan pembayaran sebelum batas waktu berakhir.');
    }

    public function cancel(CancelBookingRequest $request, string $code): RedirectResponse
    {
        $booking = Booking::query()
            ->where('booking_code', $code)
            ->firstOrFail();

        $this->authorize('cancel', $booking);

        $this->bookingService->cancelBooking(
            $request->user(),
            $booking,
            $request->validated('reason')
        );

        return redirect()
            ->route('customer.bookings.show', $booking->booking_code)
            ->with('status', 'Reservasi berhasil dibatalkan.');
    }
}
