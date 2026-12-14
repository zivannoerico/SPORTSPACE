<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'pending_verification');

        $query = Payment::query()
            ->with(['booking.customer', 'booking.venue', 'verifier'])
            ->latest('uploaded_at')
            ->latest('id');

        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        $payments = $query->paginate(15)->withQueryString();

        return view('pages.admin.payments', [
            'payments' => $payments,
            'status' => $status,
        ]);
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorize('verify', $payment);

        $this->paymentService->approvePayment($request->user(), $payment);

        return redirect()
            ->route('admin.payments')
            ->with('status', 'Pembayaran berhasil diverifikasi dan booking dikonfirmasi.');
    }

    public function reject(RejectPaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->authorize('verify', $payment);

        $this->paymentService->rejectPayment(
            $request->user(),
            $payment,
            $request->validated('reason')
        );

        return redirect()
            ->route('admin.payments')
            ->with('status', 'Pembayaran ditolak dengan alasan tercatat.');
    }
}
