<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\OperatingHour;
use App\Models\Venue;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class AvailabilityService
{
    /**
     * Slot statuses that still hold/block a court schedule.
     *
     * @var array<int, string>
     */
    public const BLOCKING_STATUSES = [
        'pending_payment',
        'pending_verification',
        'confirmed',
        'completed',
    ];

    /**
     * Generate 1-hour availability slots for a court on a given date.
     *
     * @return array{
     *     court_id: int,
     *     court_name: string,
     *     date: string,
     *     is_closed: bool,
     *     open_time: ?string,
     *     close_time: ?string,
     *     slots: array<int, array{
     *         start_time: string,
     *         end_time: string,
     *         label: string,
     *         available: bool,
     *         reason: string
     *     }>
     * }
     */
    public function getCourtSlotsForDate(Venue $venue, Court $court, CarbonInterface $date): array
    {
        $tz = config('app.timezone', 'Asia/Jakarta');
        $targetDate = CarbonImmutable::parse($date->format('Y-m-d'), $tz)->startOfDay();
        $dateString = $targetDate->toDateString();

        if ($court->venue_id !== $venue->id || $court->status !== 'active' || $venue->status !== 'approved') {
            return [
                'court_id' => $court->id,
                'court_name' => $court->name,
                'date' => $dateString,
                'is_closed' => true,
                'open_time' => null,
                'close_time' => null,
                'slots' => [],
            ];
        }

        $operatingHour = OperatingHour::query()
            ->where('venue_id', $venue->id)
            ->where('day_of_week', $targetDate->dayOfWeek)
            ->first();

        if (! $operatingHour || $operatingHour->is_closed || ! $operatingHour->open_time || ! $operatingHour->close_time) {
            return [
                'court_id' => $court->id,
                'court_name' => $court->name,
                'date' => $dateString,
                'is_closed' => true,
                'open_time' => null,
                'close_time' => null,
                'slots' => [],
            ];
        }

        $openStr = substr((string) $operatingHour->open_time, 0, 5);
        $closeStr = substr((string) $operatingHour->close_time, 0, 5);

        $blocks = CourtBlock::query()
            ->where('venue_id', $venue->id)
            ->whereDate('block_date', $dateString)
            ->where(function ($query) use ($court): void {
                $query->whereNull('court_id')
                    ->orWhere('court_id', $court->id);
            })
            ->get();

        $bookings = Booking::query()
            ->where('court_id', $court->id)
            ->whereDate('booking_date', $dateString)
            ->where(function ($query): void {
                $query->whereIn('status', ['pending_verification', 'confirmed', 'completed'])
                    ->orWhere(function ($sub): void {
                        $sub->where('status', 'pending_payment')
                            ->where(function ($exp): void {
                                $exp->whereNull('expires_at')
                                    ->orWhere('expires_at', '>', now());
                            });
                    });
            })
            ->get(['start_time', 'end_time']);

        $now = CarbonImmutable::now($tz);
        $isPastDate = $targetDate->lt($now->startOfDay());

        $cursor = CarbonImmutable::parse($dateString . ' ' . $openStr, $tz);
        $closeAt = CarbonImmutable::parse($dateString . ' ' . $closeStr, $tz);

        $slots = [];

        while ($cursor->addHour()->lte($closeAt)) {
            $slotEnd = $cursor->addHour();
            $startHi = $cursor->format('H:i');
            $endHi = $slotEnd->format('H:i');
            $startHis = $cursor->format('H:i:s');
            $endHis = $slotEnd->format('H:i:s');

            $reason = 'available';

            if ($isPastDate || ($targetDate->isSameDay($now) && $cursor->lte($now))) {
                $reason = 'past';
            } elseif ($this->overlapsCourtBlock($blocks, $startHis, $endHis)) {
                $reason = 'blocked';
            } elseif ($this->overlapsBookings($bookings, $startHis, $endHis)) {
                $reason = 'booked';
            }

            $slots[] = [
                'start_time' => $startHi,
                'end_time' => $endHi,
                'label' => str_replace(':', '.', $startHi) . ' - ' . str_replace(':', '.', $endHi),
                'available' => $reason === 'available',
                'reason' => $reason,
            ];

            $cursor = $slotEnd;
        }

        return [
            'court_id' => $court->id,
            'court_name' => $court->name,
            'date' => $dateString,
            'is_closed' => false,
            'open_time' => $openStr,
            'close_time' => $closeStr,
            'slots' => $slots,
        ];
    }

    /**
     * Check whether a requested time range is valid and available for booking.
     *
     * @return array{available: bool, reason: ?string, message: ?string}
     */
    public function checkRangeAvailability(
        Venue $venue,
        Court $court,
        CarbonInterface $date,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null
    ): array {
        $tz = config('app.timezone', 'Asia/Jakarta');
        $targetDate = CarbonImmutable::parse($date->format('Y-m-d'), $tz)->startOfDay();
        $dateString = $targetDate->toDateString();

        if ($venue->status !== 'approved') {
            return ['available' => false, 'reason' => 'venue_inactive', 'message' => 'Venue tidak aktif atau belum disetujui.'];
        }

        if ($court->venue_id !== $venue->id || $court->status !== 'active') {
            return ['available' => false, 'reason' => 'court_inactive', 'message' => 'Lapangan tidak tersedia untuk dipesan.'];
        }

        $startAt = CarbonImmutable::parse($dateString . ' ' . $startTime, $tz);
        $endAt = CarbonImmutable::parse($dateString . ' ' . $endTime, $tz);

        if ($endAt->lte($startAt)) {
            return ['available' => false, 'reason' => 'invalid_range', 'message' => 'Jam selesai harus lebih akhir dari jam mulai.'];
        }

        $now = CarbonImmutable::now($tz);
        if ($startAt->lte($now)) {
            return ['available' => false, 'reason' => 'past', 'message' => 'Waktu reservasi sudah lewat.'];
        }

        $operatingHour = OperatingHour::query()
            ->where('venue_id', $venue->id)
            ->where('day_of_week', $targetDate->dayOfWeek)
            ->first();

        if (! $operatingHour || $operatingHour->is_closed || ! $operatingHour->open_time || ! $operatingHour->close_time) {
            return ['available' => false, 'reason' => 'closed', 'message' => 'Venue tutup pada tanggal yang dipilih.'];
        }

        $openAt = CarbonImmutable::parse($dateString . ' ' . substr((string) $operatingHour->open_time, 0, 5), $tz);
        $closeAt = CarbonImmutable::parse($dateString . ' ' . substr((string) $operatingHour->close_time, 0, 5), $tz);

        if ($startAt->lt($openAt) || $endAt->gt($closeAt)) {
            return ['available' => false, 'reason' => 'outside_hours', 'message' => 'Waktu reservasi berada di luar jam operasional venue.'];
        }

        $startHis = $startAt->format('H:i:s');
        $endHis = $endAt->format('H:i:s');

        $hasBlock = CourtBlock::query()
            ->where('venue_id', $venue->id)
            ->whereDate('block_date', $dateString)
            ->where(function ($query) use ($court): void {
                $query->whereNull('court_id')
                    ->orWhere('court_id', $court->id);
            })
            ->where(function ($query) use ($startHis, $endHis): void {
                $query->whereNull('start_time')
                    ->orWhereNull('end_time')
                    ->orWhere(function ($overlap) use ($startHis, $endHis): void {
                        $overlap->where('start_time', '<', $endHis)
                            ->where('end_time', '>', $startHis);
                    });
            })
            ->exists();

        if ($hasBlock) {
            return ['available' => false, 'reason' => 'blocked', 'message' => 'Jadwal pada waktu tersebut sedang diblokir oleh pengelola venue.'];
        }

        $bookingQuery = Booking::query()
            ->where('court_id', $court->id)
            ->whereDate('booking_date', $dateString)
            ->where(function ($query): void {
                $query->whereIn('status', ['pending_verification', 'confirmed', 'completed'])
                    ->orWhere(function ($sub): void {
                        $sub->where('status', 'pending_payment')
                            ->where(function ($exp): void {
                                $exp->whereNull('expires_at')
                                    ->orWhere('expires_at', '>', now());
                            });
                    });
            })
            ->where('start_time', '<', $endHis)
            ->where('end_time', '>', $startHis);

        if ($ignoreBookingId !== null) {
            $bookingQuery->where('id', '!=', $ignoreBookingId);
        }

        if ($bookingQuery->exists()) {
            return ['available' => false, 'reason' => 'booked', 'message' => 'Jadwal yang dipilih sudah dipesan oleh pengguna lain.'];
        }

        return ['available' => true, 'reason' => null, 'message' => null];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, CourtBlock>  $blocks
     */
    private function overlapsCourtBlock($blocks, string $startHis, string $endHis): bool
    {
        foreach ($blocks as $block) {
            if ($block->start_time === null || $block->end_time === null) {
                return true;
            }

            $blockStart = substr((string) $block->start_time, 0, 8);
            $blockEnd = substr((string) $block->end_time, 0, 8);

            if ($blockStart < $endHis && $blockEnd > $startHis) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Booking>  $bookings
     */
    private function overlapsBookings($bookings, string $startHis, string $endHis): bool
    {
        foreach ($bookings as $booking) {
            if ($booking->start_time === null || $booking->end_time === null) {
                continue;
            }

            $bookedStart = substr((string) $booking->start_time, 0, 8);
            $bookedEnd = substr((string) $booking->end_time, 0, 8);

            if ($bookedStart < $endHis && $bookedEnd > $startHis) {
                return true;
            }
        }

        return false;
    }
}
