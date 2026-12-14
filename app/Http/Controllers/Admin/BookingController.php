<?php

namespace App\Http\Controllers\Admin;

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
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $query = Booking::query()
            ->with(['customer', 'venue.sportCategories', 'court.sportCategory', 'gymPackage', 'payment'])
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
                    ->orWhereHas('customer', fn (Builder $cq) => $cq->where('name', 'like', $like))
                    ->orWhereHas('venue', fn (Builder $vq) => $vq->where('name', 'like', $like));
            });
        }

        $paginator = $query->paginate(15)->withQueryString();
        $sample = require resource_path('data/sample.php');

        return view('pages.admin.bookings', [
            'bookings' => $paginator->getCollection()->map(fn (Booking $b): array => BookingViewPresenter::present($b))->all(),
            'paginator' => $paginator,
            'sports' => $sample['sports'],
            'filters' => [
                'status' => $status,
                'q' => $search,
            ],
        ]);
    }
}
