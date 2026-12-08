<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\StoreGymPackageRequest;
use App\Http\Requests\Partner\UpdateGymPackageRequest;
use App\Models\GymPackage;
use App\Models\Venue;
use App\Services\VenueOperationsService;
use Illuminate\Http\RedirectResponse;

class GymPackageController extends Controller
{
    public function store(StoreGymPackageRequest $request, Venue $venue, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        $service->createGymPackage($venue, $request->validated());

        return redirect()
            ->route('partner.courts', ['venue_id' => $venue->id])
            ->with('status', 'Paket gym baru berhasil ditambahkan.');
    }

    public function update(UpdateGymPackageRequest $request, Venue $venue, GymPackage $package, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($package->venue_id !== $venue->id) {
            abort(404);
        }

        $service->updateGymPackage($venue, $package, $request->validated());

        return redirect()
            ->route('partner.courts', ['venue_id' => $venue->id])
            ->with('status', 'Paket gym berhasil diperbarui.');
    }

    public function destroy(Venue $venue, GymPackage $package, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($package->venue_id !== $venue->id) {
            abort(404);
        }

        $service->deleteGymPackage($venue, $package);

        return redirect()
            ->route('partner.courts', ['venue_id' => $venue->id])
            ->with('status', 'Paket gym berhasil dihapus.');
    }
}
