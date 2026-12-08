<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('partnerProfile.venues.images');
        $profile = $user->partnerProfile;

        return view('pages.partner.overview', [
            'user' => $user,
            'profile' => $profile,
            'venues' => $profile?->venues ?? collect(),
        ]);
    }
}
