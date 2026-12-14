<?php

namespace App\Support;

use App\Models\Booking;

class BookingViewPresenter
{
    /**
     * Map a Booking model into the display array shape expected by Blade dashboard views.
     *
     * @return array<string, mixed>
     */
    public static function present(Booking $booking): array
    {
        $sportSlug = $booking->court?->sportCategory?->slug
            ?? $booking->venue?->sportCategories?->first()?->slug
            ?? ($booking->booking_type === 'gym_package' ? 'gym' : 'futsal');

        $sportKey = $sportSlug === 'basketball' ? 'basket' : $sportSlug;

        $uiStatus = match ($booking->status) {
            'pending_payment' => 'waiting_payment',
            'pending_verification' => 'waiting_verification',
            default => $booking->status,
        };

        $statusLabel = match ($booking->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'pending_verification' => 'Menunggu Verifikasi',
            'confirmed' => 'Terkonfirmasi',
            'rejected' => 'Pembayaran Ditolak',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            'completed' => 'Selesai',
            default => ucfirst($booking->status),
        };

        $timeLabel = $booking->booking_type === 'gym_package'
            ? ($booking->valid_until ? 'Berlaku s/d ' . $booking->valid_until->format('d M Y') : 'Paket Gym')
            : (substr((string) $booking->start_time, 0, 5) . ' - ' . substr((string) $booking->end_time, 0, 5) . ' WIB');

        $durationLabel = $booking->booking_type === 'gym_package'
            ? ($booking->gymPackage?->duration_days ? $booking->gymPackage->duration_days . ' hari' : 'Paket')
            : (($booking->duration_hours ?? 1) . ' jam');

        $primaryImg = $booking->venue?->images?->firstWhere('is_primary', true)
            ?? $booking->venue?->images?->first();
        $imgPath = $primaryImg
            ? (str_starts_with($primaryImg->path, 'images/') ? $primaryImg->path : 'storage/' . $primaryImg->path)
            : 'images/venues/futsal.jpg';

        $bankLabel = $booking->payment
            ? ($booking->payment->bank_name_snapshot . ' · ' . $booking->payment->account_number_snapshot . ' (' . $booking->payment->account_holder_snapshot . ')')
            : '-';

        return [
            'id' => $booking->id,
            'code' => $booking->booking_code,
            'sport' => $sportKey,
            'venue' => $booking->venue?->name ?? '-',
            'location' => $booking->venue?->district ? 'Kecamatan ' . $booking->venue->district . ', Kabupaten Banyuwangi' : '-',
            'court' => $booking->item_name_snapshot,
            'item' => $booking->item_name_snapshot,
            'image' => $imgPath,
            'customer' => $booking->customer?->name ?? '-',
            'date' => $booking->booking_date?->translatedFormat('d M Y') ?? '-',
            'time' => $timeLabel,
            'duration' => $durationLabel,
            'price' => (float) $booking->subtotal,
            'fee' => (float) $booking->service_fee,
            'total' => (float) $booking->total_amount,
            'status' => $uiStatus,
            'raw_status' => $booking->status,
            'status_label' => $statusLabel,
            'payment_status' => $booking->payment?->status ?? 'unpaid',
            'bank' => $bankLabel,
            'bank_name' => $booking->payment?->bank_name_snapshot,
            'account_number' => $booking->payment?->account_number_snapshot,
            'account_holder' => $booking->payment?->account_holder_snapshot,
            'rejection_reason' => $booking->payment?->rejection_reason,
        ];
    }
}
