<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CompleteFinishedBookings extends Command
{
    protected $signature = 'bookings:complete-finished';

    protected $description = 'Tandai booking yang sudah melewati checkout sebagai completed';

    public function handle(): int
    {
        $affected = Booking::query()
            ->whereIn('status', [
                Booking::STATUS_APPROVED,
                Booking::STATUS_ONGOING,
                Booking::STATUS_LEGACY_CONFIRMED,
            ])
            ->whereNotNull('checkout_datetime')
            ->where('checkout_datetime', '<=', Carbon::now())
            ->update([
                'status' => Booking::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);

        $this->info("{$affected} booking selesai ditandai completed.");

        return self::SUCCESS;
    }
}
