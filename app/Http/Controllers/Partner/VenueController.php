<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\StorePartnerVenueRequest;
use App\Http\Requests\Partner\StoreVenueImagesRequest;
use App\Http\Requests\Partner\UpdatePartnerVenueRequest;
use App\Models\SportCategory;
use App\Models\Venue;
use App\Models\VenueImage;
use App\Services\VenueImageService;
use App\Services\VenueManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->partnerProfile;
        $venues = $profile
            ? $profile->venues()->with(['images', 'sportCategories', 'courts', 'gymPackages'])->latest()->get()
            : collect();

        return view('pages.partner.venues', [
            'venues' => $venues,
            'categories' => SportCategory::where('is_active', true)->orderBy('id')->get(),
            'districts' => config('sportspace.banyuwangi_districts', []),
        ]);
    }

    public function store(StorePartnerVenueRequest $request, VenueManagementService $service): RedirectResponse
    {
        $this->authorize('create', Venue::class);

        $service->createForPartner(
            $request->user()->partnerProfile,
            $request->validated(),
            $request->file('images', [])
        );

        return redirect()
            ->route('partner.venues')
            ->with('status', 'Venue baru berhasil ditambahkan dan menunggu persetujuan Super Admin.');
    }

    public function show(Venue $venue): View
    {
        $this->authorize('view', $venue);

        $venue->load(['images', 'sportCategories', 'courts', 'gymPackages', 'operatingHours']);

        return view('pages.partner.venue-detail', [
            'venue' => $venue,
            'categories' => SportCategory::where('is_active', true)->orderBy('id')->get(),
            'districts' => config('sportspace.banyuwangi_districts', []),
        ]);
    }

    public function update(UpdatePartnerVenueRequest $request, Venue $venue, VenueManagementService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        $service->updateForPartner($venue, $request->validated());

        return redirect()
            ->route('partner.venues')
            ->with('status', 'Informasi venue berhasil diperbarui.');
    }

    public function storeImages(StoreVenueImagesRequest $request, Venue $venue, VenueImageService $imageService): RedirectResponse
    {
        $this->authorize('manageImages', $venue);

        try {
            $imageService->storeMany($venue, $request->file('images', []));
        } catch (RuntimeException $e) {
            return back()->withErrors(['images' => $e->getMessage()]);
        }

        return back()->with('status', 'Foto venue berhasil ditambahkan.');
    }

    public function destroyImage(Venue $venue, VenueImage $image, VenueImageService $imageService): RedirectResponse
    {
        $this->authorize('manageImages', $venue);

        if ($image->venue_id !== $venue->id) {
            abort(404);
        }

        try {
            $imageService->delete($image);
        } catch (RuntimeException $e) {
            return back()->withErrors(['images' => $e->getMessage()]);
        }

        return back()->with('status', 'Foto venue berhasil dihapus.');
    }
}
