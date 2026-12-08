<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectApplicationRequest;
use App\Models\PartnerProfile;
use App\Services\ApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerApprovalController extends Controller
{
    public function index(): View
    {
        $partners = PartnerProfile::with(['user', 'venues.sportCategories'])
            ->latest('submitted_at')
            ->get();

        return view('pages.admin.partner-approvals', [
            'partners' => $partners,
        ]);
    }

    public function approve(Request $request, PartnerProfile $partnerProfile, ApprovalService $service): RedirectResponse
    {
        $service->approvePartner($partnerProfile, $request->user());

        return back()->with('status', "Mitra {$partnerProfile->business_name} berhasil disetujui.");
    }

    public function reject(RejectApplicationRequest $request, PartnerProfile $partnerProfile, ApprovalService $service): RedirectResponse
    {
        $service->rejectPartner(
            $partnerProfile,
            $request->user(),
            $request->validated('rejection_reason')
        );

        return back()->with('status', "Pengajuan mitra {$partnerProfile->business_name} ditolak.");
    }
}
