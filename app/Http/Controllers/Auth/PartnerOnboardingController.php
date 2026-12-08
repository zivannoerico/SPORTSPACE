<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PartnerOnboardingRequest;
use App\Models\SportCategory;
use App\Services\PartnerOnboardingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PartnerOnboardingController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.register-partner', [
            'categories' => SportCategory::where('is_active', true)->orderBy('id')->get(),
            'districts' => config('sportspace.banyuwangi_districts', []),
        ]);
    }

    public function store(PartnerOnboardingRequest $request, PartnerOnboardingService $service): RedirectResponse
    {
        $result = $service->register(
            $request->validated(),
            $request->file('images', [])
        );

        Auth::login($result['user']);
        $request->session()->regenerate();

        return redirect()
            ->route('partner.overview')
            ->with('status', 'Pengajuan mitra dan venue berhasil dikirim. Menunggu verifikasi Super Admin.');
    }
}
