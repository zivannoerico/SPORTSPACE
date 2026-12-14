<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    public function show(Payment $payment): StreamedResponse
    {
        $payment->loadMissing('booking.venue.partner');

        $this->authorize('viewProof', $payment);

        $disk = $payment->proof_disk ?: 'local';

        if (! $payment->proof_path || ! Storage::disk($disk)->exists($payment->proof_path)) {
            abort(404);
        }

        return Storage::disk($disk)->response($payment->proof_path);
    }
}
