<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectApplicationRequest;
use App\Models\Venue;
use App\Services\ApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VenueApprovalController extends Controller
{
    public function index(): View
    {
        $venues = Venue::with(['partner.user', 'images', 'sportCategories'])
            ->latest()
            ->get();

        return view('pages.admin.venue-approvals', [
            'venues' => $venues,
        ]);
    }

    public function approve(Request $request, Venue $venue, ApprovalService $service): RedirectResponse
    {
        $this->authorize('approve', $venue);

        $service->approveVenue($venue, $request->user());

        return back()->with('status', "Venue {$venue->name} berhasil disetujui.");
    }

    public function reject(RejectApplicationRequest $request, Venue $venue, ApprovalService $service): RedirectResponse
    {
        $this->authorize('approve', $venue);

        $service->rejectVenue(
            $venue,
            $request->user(),
            $request->validated('rejection_reason')
        );

        return back()->with('status', "Venue {$venue->name} ditolak.");
    }
}
