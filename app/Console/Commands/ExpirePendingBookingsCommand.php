<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class ExpirePendingBookingsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'bookings:expire-pending';

    /**
     * @var string
     */
    protected $description = 'Expire pending_payment bookings whose 30-minute payment window has elapsed.';

    public function handle(BookingService $bookingService): int
    {
        $expiredCount = $bookingService->expireOverdueBookings();

        $this->info("Expired {$expiredCount} overdue pending booking(s).");

        return self::SUCCESS;
    }
}
