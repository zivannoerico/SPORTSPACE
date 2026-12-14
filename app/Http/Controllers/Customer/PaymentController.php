<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\UploadPaymentProofRequest;
use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function store(UploadPaymentProofRequest $request, string $code): RedirectResponse
    {
        $booking = Booking::query()
            ->where('booking_code', $code)
            ->firstOrFail();

        $this->authorize('uploadProof', $booking);

        $this->paymentService->uploadProof(
            $request->user(),
            $booking,
            $request->file('proof')
        );

        return redirect()
            ->route('customer.bookings.show', $booking->booking_code)
            ->with('status', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi admin.');
    }
}
