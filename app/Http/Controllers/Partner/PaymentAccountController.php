<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Partner\Concerns\ResolvesPartnerVenue;
use App\Http\Requests\Partner\StorePaymentAccountRequest;
use App\Http\Requests\Partner\UpdatePaymentAccountRequest;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use App\Services\VenueOperationsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentAccountController extends Controller
{
    use ResolvesPartnerVenue;

    public function index(Request $request): View
    {
        ['venues' => $venues, 'activeVenue' => $activeVenue] = $this->resolvePartnerVenues($request, [
            'paymentAccounts',
        ]);

        $accounts = $activeVenue
            ? $activeVenue->paymentAccounts()->orderByDesc('is_primary')->latest()->get()
            : collect();

        $primaryAccount = $accounts->firstWhere('is_primary', true) ?? $accounts->first();

        return view('pages.partner.payment', [
            'venues' => $venues,
            'activeVenue' => $activeVenue,
            'accounts' => $accounts,
            'primaryAccount' => $primaryAccount,
        ]);
    }

    public function store(StorePaymentAccountRequest $request, Venue $venue, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        $service->createPaymentAccount($venue, $request->validated());

        return redirect()
            ->route('partner.payment', ['venue_id' => $venue->id])
            ->with('status', 'Rekening pembayaran berhasil ditambahkan.');
    }

    public function update(UpdatePaymentAccountRequest $request, Venue $venue, VenuePaymentAccount $paymentAccount, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($paymentAccount->venue_id !== $venue->id) {
            abort(404);
        }

        $service->updatePaymentAccount($venue, $paymentAccount, $request->validated());

        return redirect()
            ->route('partner.payment', ['venue_id' => $venue->id])
            ->with('status', 'Rekening pembayaran berhasil diperbarui.');
    }

    public function destroy(Venue $venue, VenuePaymentAccount $paymentAccount, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        if ($paymentAccount->venue_id !== $venue->id) {
            abort(404);
        }

        $service->deletePaymentAccount($venue, $paymentAccount);

        return redirect()
            ->route('partner.payment', ['venue_id' => $venue->id])
            ->with('status', 'Rekening pembayaran berhasil dihapus.');
    }
}
