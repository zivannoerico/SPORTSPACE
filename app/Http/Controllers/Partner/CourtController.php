<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Partner\Concerns\ResolvesPartnerVenue;
use App\Http\Requests\Partner\StoreCourtRequest;
use App\Http\Requests\Partner\UpdateCourtRequest;
use App\Models\Court;
use App\Models\Venue;
use App\Services\VenueOperationsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourtController extends Controller
{
    use ResolvesPartnerVenue;

    public function index(Request $request): View
    {
        ['venues' => $venues, 'activeVenue' => $activeVenue] = $this->resolvePartnerVenues($request, [
            'sportCategories',
            'courts.sportCategory',
            'gymPackages',
        ]);

        $hourlyCategories = $activeVenue
            ? $activeVenue->sportCategories->where('booking_model', 'hourly_court')->values()
            : collect();

        $hasGymCategory = $activeVenue
            ? $activeVenue->sportCategories->contains('slug', 'gym')
            : false;

        return view('pages.partner.courts', [
            'venues' => $venues,
            'activeVenue' => $activeVenue,
            'hourlyCategories' => $hourlyCategories,
            'hasGymCategory' => $hasGymCategory,
            'courts' => $activeVenue ? $activeVenue->courts : collect(),
            'gymPackages' => $activeVenue ? $activeVenue->gymPackages : collect(),
        ]);
    }

    public function show(Venue $venue, Court $court): View
    {
        $this->authorize('update', $venue);

        if ($court->venue_id !== $venue->id) {
            abort(404);
        }

        $venue->load('sportCategories');
        $hourlyCategories = $venue->sportCategories->where('booking_model', 'hourly_court')->values();

        return view('pages.partner.court-detail', [
            'venue' => $venue,
            'court' => $court->load('sportCategory'),
            'hourlyCategories' => $hourlyCategories,
        ]);
    }

    public function store(StoreCourtRequest $request, Venue $venue, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        $service->createCourt($venue, $request->validated());

        return redirect()
            ->route('partner.courts', ['venue_id' => $venue->id])
            ->with('status', 'Lapangan baru berhasil ditambahkan.');
    }

    public function update(UpdateCourtRequest $request, Venue $venue, Court $court, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($court->venue_id !== $venue->id) {
            abort(404);
        }

        $service->updateCourt($venue, $court, $request->validated());

        return redirect()
            ->route('partner.courts', ['venue_id' => $venue->id])
            ->with('status', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Venue $venue, Court $court, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($court->venue_id !== $venue->id) {
            abort(404);
        }

        $result = $service->deleteOrDeactivateCourt($venue, $court);

        $message = $result === 'deactivated'
            ? 'Lapangan memiliki riwayat booking sehingga dinonaktifkan alih-alih dihapus permanen.'
            : 'Lapangan berhasil dihapus.';

        return redirect()
            ->route('partner.courts', ['venue_id' => $venue->id])
            ->with('status', $message);
    }
}
