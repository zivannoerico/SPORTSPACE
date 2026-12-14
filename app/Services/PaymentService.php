<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function uploadProof(User $customer, Booking $booking, UploadedFile $file): Payment
    {
        return DB::transaction(function () use ($customer, $booking, $file): Payment {
            $lockedBooking = Booking::query()
                ->with('payment')
                ->lockForUpdate()
                ->findOrFail($booking->id);

            if ($lockedBooking->customer_id !== $customer->id) {
                abort(403);
            }

            if (! in_array($lockedBooking->status, ['pending_payment', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'proof' => 'Bukti pembayaran tidak dapat diunggah untuk status booking saat ini.',
                ]);
            }

            if ($lockedBooking->status === 'pending_payment' && $lockedBooking->expires_at && $lockedBooking->expires_at->lte(now())) {
                throw ValidationException::withMessages([
                    'proof' => 'Batas waktu pembayaran 30 menit telah berakhir.',
                ]);
            }

            $payment = $lockedBooking->payment;
            if (! $payment) {
                throw ValidationException::withMessages([
                    'proof' => 'Data instruksi pembayaran tidak ditemukan untuk reservasi ini.',
                ]);
            }

            $oldDisk = $payment->proof_disk ?: 'local';
            $oldPath = $payment->proof_path;

            $newPath = $file->store('payment-proofs/' . $lockedBooking->id, 'local');

            $payment->update([
                'proof_disk' => 'local',
                'proof_path' => $newPath,
                'status' => 'pending_verification',
                'rejection_reason' => null,
                'verified_by' => null,
                'verified_at' => null,
                'uploaded_at' => now(),
            ]);

            $previousStatus = $lockedBooking->status;
            $lockedBooking->update([
                'status' => 'pending_verification',
            ]);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'previous_status' => $previousStatus,
                'new_status' => 'pending_verification',
                'changed_by' => $customer->id,
                'reason' => 'Customer mengunggah bukti pembayaran.',
                'created_at' => now(),
            ]);

            if ($oldPath && $oldPath !== $newPath && Storage::disk($oldDisk)->exists($oldPath)) {
                Storage::disk($oldDisk)->delete($oldPath);
            }

            return $payment->fresh(['booking']);
        });
    }

    public function approvePayment(User $admin, Payment $payment): Payment
    {
        return DB::transaction(function () use ($admin, $payment): Payment {
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->status !== 'pending_verification') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran tidak berada dalam status menunggu verifikasi.',
                ]);
            }

            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($lockedPayment->booking_id);
            $previousStatus = $lockedBooking->status;

            $lockedPayment->update([
                'status' => 'verified',
                'rejection_reason' => null,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $bookingUpdates = [
                'status' => 'confirmed',
            ];

            if ($lockedBooking->booking_type === 'gym_package') {
                $bookingUpdates['package_usage_status'] = 'active';
            }

            $lockedBooking->update($bookingUpdates);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'previous_status' => $previousStatus,
                'new_status' => 'confirmed',
                'changed_by' => $admin->id,
                'reason' => 'Pembayaran diverifikasi oleh admin.',
                'created_at' => now(),
            ]);

            return $lockedPayment->fresh(['booking', 'verifier']);
        });
    }

    public function rejectPayment(User $admin, Payment $payment, string $reason): Payment
    {
        return DB::transaction(function () use ($admin, $payment, $reason): Payment {
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->status !== 'pending_verification') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran tidak berada dalam status menunggu verifikasi.',
                ]);
            }

            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($lockedPayment->booking_id);
            $previousStatus = $lockedBooking->status;

            $lockedPayment->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $lockedBooking->update([
                'status' => 'rejected',
            ]);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'previous_status' => $previousStatus,
                'new_status' => 'rejected',
                'changed_by' => $admin->id,
                'reason' => 'Pembayaran ditolak: ' . $reason,
                'created_at' => now(),
            ]);

            return $lockedPayment->fresh(['booking', 'verifier']);
        });
    }
}
