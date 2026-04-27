<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutoCancelPendingBookings extends Command
{
    protected $signature = 'bookings:auto-cancel-pending';

    protected $description = 'Auto cancel booking berstatus pending yang lebih dari 1 jam';

    public function handle(): int
    {
        $threshold = Carbon::now()->subHour();

        $affected = Booking::query()
            ->where('status', Booking::STATUS_PENDING)
            ->where('created_at', '<=', $threshold)
            ->update(['status' => Booking::STATUS_CANCELLED]);

        $this->info("{$affected} booking pending di-cancel otomatis.");

        return self::SUCCESS;
    }
}
