<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class CompletePastBookingsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'bookings:complete-past';

    /**
     * @var string
     */
    protected $description = 'Mark confirmed bookings whose play schedule or package validity has passed as completed.';

    public function handle(BookingService $bookingService): int
    {
        $completedCount = $bookingService->completePastBookings();

        $this->info("Completed {$completedCount} past booking(s).");

        return self::SUCCESS;
    }
}
