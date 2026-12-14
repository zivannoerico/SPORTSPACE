<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Court;
use App\Models\GymPackage;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public const PAYMENT_WINDOW_MINUTES = 30;

    public const MAX_ACTIVE_PENDING_BOOKINGS = 3;

    public function __construct(private readonly AvailabilityService $availabilityService)
    {
    }

    /**
     * Create an hourly court booking with transaction-level conflict checking and payment snapshot.
     *
     * @param  array{
     *     venue_id: int,
     *     court_id: int,
     *     booking_date: string,
     *     start_time: string,
     *     end_time: string
     * }  $data
     */
    public function createCourtBooking(User $customer, array $data): Booking
    {
        return DB::transaction(function () use ($customer, $data): Booking {
            $this->ensureWithinPendingLimit($customer);

            $venue = Venue::publiclyVisible()
                ->lockForUpdate()
                ->findOrFail($data['venue_id']);

            $court = Court::query()
                ->where('venue_id', $venue->id)
                ->lockForUpdate()
                ->findOrFail($data['court_id']);

            $tz = config('app.timezone', 'Asia/Jakarta');
            $date = CarbonImmutable::parse($data['booking_date'], $tz)->startOfDay();
            $startAt = CarbonImmutable::parse($date->toDateString() . ' ' . $data['start_time'], $tz);
            $endAt = CarbonImmutable::parse($date->toDateString() . ' ' . $data['end_time'], $tz);

            $durationMinutes = $startAt->diffInMinutes($endAt, false);
            if ($durationMinutes < 60 || $durationMinutes % 60 !== 0) {
                throw ValidationException::withMessages([
                    'end_time' => 'Durasi reservasi harus dalam kelipatan 1 jam penuh.',
                ]);
            }

            $availability = $this->availabilityService->checkRangeAvailability(
                $venue,
                $court,
                $date,
                $startAt->format('H:i'),
                $endAt->format('H:i')
            );

            if (! $availability['available']) {
                throw ValidationException::withMessages([
                    'schedule' => $availability['message'] ?? 'Jadwal tidak tersedia untuk dipesan.',
                ]);
            }

            $paymentAccount = $this->resolveActivePaymentAccount($venue);

            $durationHours = (int) ($durationMinutes / 60);
            $unitPrice = round((float) $court->hourly_price, 2);
            $subtotal = round($unitPrice * $durationHours, 2);
            $serviceFee = 0.00;
            $totalAmount = round($subtotal + $serviceFee, 2);

            $booking = Booking::create([
                'booking_code' => $this->generateUniqueBookingCode(),
                'customer_id' => $customer->id,
                'venue_id' => $venue->id,
                'booking_type' => 'court_hourly',
                'court_id' => $court->id,
                'gym_package_id' => null,
                'booking_date' => $date->toDateString(),
                'start_time' => $startAt->format('H:i:s'),
                'end_time' => $endAt->format('H:i:s'),
                'duration_hours' => $durationHours,
                'item_name_snapshot' => $court->name,
                'unit_price_snapshot' => $unitPrice,
                'subtotal' => $subtotal,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'status' => 'pending_payment',
                'expires_at' => now()->addMinutes(self::PAYMENT_WINDOW_MINUTES),
            ]);

            $this->createPaymentSnapshot($booking, $paymentAccount);
            $this->recordStatusHistory(
                $booking,
                null,
                'pending_payment',
                $customer->id,
                'Reservasi lapangan dibuat oleh customer.'
            );

            return $booking->load(['venue', 'court', 'payment', 'statusHistories']);
        });
    }

    /**
     * Create a gym package booking with payment snapshot.
     *
     * @param  array{
     *     venue_id: int,
     *     gym_package_id: int,
     *     booking_date: string
     * }  $data
     */
    public function createGymBooking(User $customer, array $data): Booking
    {
        return DB::transaction(function () use ($customer, $data): Booking {
            $this->ensureWithinPendingLimit($customer);

            $venue = Venue::publiclyVisible()
                ->lockForUpdate()
                ->findOrFail($data['venue_id']);

            $package = GymPackage::query()
                ->where('venue_id', $venue->id)
                ->lockForUpdate()
                ->findOrFail($data['gym_package_id']);

            if ($package->status !== 'active') {
                throw ValidationException::withMessages([
                    'gym_package_id' => 'Paket gym yang dipilih sedang tidak aktif.',
                ]);
            }

            $tz = config('app.timezone', 'Asia/Jakarta');
            $startDate = CarbonImmutable::parse($data['booking_date'], $tz)->startOfDay();
            if ($startDate->lt(CarbonImmutable::now($tz)->startOfDay())) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Tanggal mulai paket tidak boleh di masa lalu.',
                ]);
            }

            $paymentAccount = $this->resolveActivePaymentAccount($venue);

            $unitPrice = round((float) $package->price, 2);
            $subtotal = $unitPrice;
            $serviceFee = 0.00;
            $totalAmount = round($subtotal + $serviceFee, 2);
            $validUntil = $startDate->addDays(max(0, $package->duration_days - 1));

            $booking = Booking::create([
                'booking_code' => $this->generateUniqueBookingCode(),
                'customer_id' => $customer->id,
                'venue_id' => $venue->id,
                'booking_type' => 'gym_package',
                'court_id' => null,
                'gym_package_id' => $package->id,
                'booking_date' => $startDate->toDateString(),
                'valid_until' => $validUntil->toDateString(),
                'package_session_quota' => $package->session_quota,
                'remaining_sessions' => $package->session_quota,
                'package_usage_status' => 'pending',
                'item_name_snapshot' => $package->name,
                'unit_price_snapshot' => $unitPrice,
                'subtotal' => $subtotal,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'status' => 'pending_payment',
                'expires_at' => now()->addMinutes(self::PAYMENT_WINDOW_MINUTES),
            ]);

            $this->createPaymentSnapshot($booking, $paymentAccount);
            $this->recordStatusHistory(
                $booking,
                null,
                'pending_payment',
                $customer->id,
                'Reservasi paket gym dibuat oleh customer.'
            );

            return $booking->load(['venue', 'gymPackage', 'payment', 'statusHistories']);
        });
    }

    /**
     * Cancel a booking owned by the customer according to cancellation rules.
     */
    public function cancelBooking(User $customer, Booking $booking, string $reason): Booking
    {
        return DB::transaction(function () use ($customer, $booking, $reason): Booking {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($locked->customer_id !== $customer->id) {
                abort(403);
            }

            if ($locked->status === 'confirmed') {
                throw ValidationException::withMessages([
                    'status' => 'Reservasi yang sudah dikonfirmasi tidak dapat dibatalkan sepihak.',
                ]);
            }

            if (! in_array($locked->status, ['pending_payment', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status reservasi saat ini tidak dapat dibatalkan.',
                ]);
            }

            $previousStatus = $locked->status;

            $updates = [
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ];

            if ($locked->booking_type === 'gym_package') {
                $updates['package_usage_status'] = 'cancelled';
            }

            $locked->update($updates);

            $this->recordStatusHistory(
                $locked,
                $previousStatus,
                'cancelled',
                $customer->id,
                $reason
            );

            return $locked->fresh(['venue', 'court', 'gymPackage', 'payment', 'statusHistories']);
        });
    }

    /**
     * Expire all pending_payment bookings whose 30-minute payment window has elapsed.
     */
    public function expireOverdueBookings(): int
    {
        $overdueIds = Booking::query()
            ->where('status', 'pending_payment')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        $expiredCount = 0;

        foreach ($overdueIds as $bookingId) {
            $didExpire = DB::transaction(function () use ($bookingId): bool {
                $locked = Booking::query()->lockForUpdate()->find($bookingId);
                if (! $locked || $locked->status !== 'pending_payment' || ! $locked->expires_at || $locked->expires_at->gt(now())) {
                    return false;
                }

                $updates = ['status' => 'expired'];
                if ($locked->booking_type === 'gym_package') {
                    $updates['package_usage_status'] = 'expired';
                }

                $locked->update($updates);

                $this->recordStatusHistory(
                    $locked,
                    'pending_payment',
                    'expired',
                    null,
                    'Batas waktu pembayaran 30 menit telah berakhir.'
                );

                return true;
            });

            if ($didExpire) {
                $expiredCount++;
            }
        }

        return $expiredCount;
    }

    /**
     * Mark confirmed bookings whose play window or package validity has passed as completed.
     */
    public function completePastBookings(): int
    {
        $tz = config('app.timezone', 'Asia/Jakarta');
        $now = CarbonImmutable::now($tz);
        $today = $now->toDateString();
        $nowTime = $now->format('H:i:s');

        $pastIds = Booking::query()
            ->where('status', 'confirmed')
            ->where(function ($query) use ($today, $nowTime): void {
                $query->where(function ($courtQuery) use ($today, $nowTime): void {
                    $courtQuery->where('booking_type', 'court_hourly')
                        ->where(function ($dt) use ($today, $nowTime): void {
                            $dt->whereDate('booking_date', '<', $today)
                                ->orWhere(function ($sameDay) use ($today, $nowTime): void {
                                    $sameDay->whereDate('booking_date', $today)
                                        ->where('end_time', '<=', $nowTime);
                                });
                        });
                })->orWhere(function ($gymQuery) use ($today): void {
                    $gymQuery->where('booking_type', 'gym_package')
                        ->whereNotNull('valid_until')
                        ->whereDate('valid_until', '<', $today);
                });
            })
            ->pluck('id');

        $completedCount = 0;

        foreach ($pastIds as $bookingId) {
            $didComplete = DB::transaction(function () use ($bookingId): bool {
                $locked = Booking::query()->lockForUpdate()->find($bookingId);
                if (! $locked || $locked->status !== 'confirmed') {
                    return false;
                }

                $updates = ['status' => 'completed'];
                if ($locked->booking_type === 'gym_package' && $locked->package_usage_status === 'active') {
                    $updates['package_usage_status'] = 'expired';
                }

                $locked->update($updates);

                $this->recordStatusHistory(
                    $locked,
                    'confirmed',
                    'completed',
                    null,
                    'Waktu penggunaan fasilitas telah selesai.'
                );

                return true;
            });

            if ($didComplete) {
                $completedCount++;
            }
        }

        return $completedCount;
    }

    private function ensureWithinPendingLimit(User $customer): void
    {
        $activePendingCount = Booking::query()
            ->where('customer_id', $customer->id)
            ->where('status', 'pending_payment')
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();

        if ($activePendingCount >= self::MAX_ACTIVE_PENDING_BOOKINGS) {
            throw ValidationException::withMessages([
                'booking' => 'Anda memiliki maksimal ' . self::MAX_ACTIVE_PENDING_BOOKINGS . ' reservasi yang masih menunggu pembayaran. Selesaikan atau batalkan terlebih dahulu.',
            ]);
        }
    }

    private function resolveActivePaymentAccount(Venue $venue): VenuePaymentAccount
    {
        $account = $venue->paymentAccounts()
            ->where('status', 'active')
            ->orderByDesc('is_primary')
            ->first();

        if (! $account) {
            throw ValidationException::withMessages([
                'payment_account' => 'Venue belum memiliki rekening pembayaran aktif.',
            ]);
        }

        return $account;
    }

    private function createPaymentSnapshot(Booking $booking, VenuePaymentAccount $account): Payment
    {
        return Payment::create([
            'booking_id' => $booking->id,
            'payment_account_id' => $account->id,
            'bank_name_snapshot' => $account->bank_name,
            'account_number_snapshot' => $account->account_number,
            'account_holder_snapshot' => $account->account_holder,
            'amount' => $booking->total_amount,
            'proof_disk' => 'local',
            'status' => 'unpaid',
        ]);
    }

    private function recordStatusHistory(
        Booking $booking,
        ?string $previousStatus,
        string $newStatus,
        ?int $changedBy,
        ?string $reason
    ): void {
        BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => $changedBy,
            'reason' => $reason,
            'created_at' => now(),
        ]);
    }

    private function generateUniqueBookingCode(): string
    {
        $datePart = now(config('app.timezone', 'Asia/Jakarta'))->format('Ymd');

        do {
            $code = 'SS-' . $datePart . '-' . strtoupper(Str::random(6));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
