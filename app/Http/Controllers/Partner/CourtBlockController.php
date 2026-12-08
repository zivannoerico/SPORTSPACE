<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\StoreCourtBlockRequest;
use App\Models\CourtBlock;
use App\Models\Venue;
use App\Services\VenueOperationsService;
use Illuminate\Http\RedirectResponse;

class CourtBlockController extends Controller
{
    public function store(StoreCourtBlockRequest $request, Venue $venue, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        $service->createCourtBlock($venue, $request->user(), $request->validated());

        return redirect()
            ->route('partner.schedules', ['venue_id' => $venue->id])
            ->with('status', 'Blokir jadwal berhasil ditambahkan.');
    }

    public function update(StoreCourtBlockRequest $request, Venue $venue, CourtBlock $courtBlock, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($courtBlock->venue_id !== $venue->id) {
            abort(404);
        }

        $service->updateCourtBlock($venue, $courtBlock, $request->user(), $request->validated());

        return redirect()
            ->route('partner.schedules', ['venue_id' => $venue->id])
            ->with('status', 'Blokir jadwal berhasil diperbarui.');
    }

    public function destroy(Venue $venue, CourtBlock $courtBlock): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($courtBlock->venue_id !== $venue->id) {
            abort(404);
        }

        $courtBlock->delete();

        return redirect()
            ->route('partner.schedules', ['venue_id' => $venue->id])
            ->with('status', 'Blokir jadwal berhasil dihapus.');
    }
}
