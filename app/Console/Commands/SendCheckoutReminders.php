<?php

namespace App\Console\Commands;

use App\Mail\BookingCheckoutReminderMail;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendCheckoutReminders extends Command
{
    protected $signature = 'bookings:send-checkout-reminders';

    protected $description = 'Kirim reminder checkout untuk booking yang akan selesai dalam 3 jam';

    public function handle(): int
    {
        $now = Carbon::now('Asia/Jakarta');
        $windowEnd = $now->copy()->addHours(3)->addMinutes(5);
        $sent = 0;

        Booking::query()
            ->with(['user', 'property'])
            ->whereIn('status', [
                Booking::STATUS_APPROVED,
                Booking::STATUS_ONGOING,
                Booking::STATUS_LEGACY_CONFIRMED,
            ])
            ->whereNull('checkout_reminder_sent_at')
            ->whereNotNull('checkout_datetime')
            ->whereBetween('checkout_datetime', [
                $now->copy()->timezone(config('app.timezone')),
                $windowEnd->copy()->timezone(config('app.timezone')),
            ])
            ->chunkById(100, function ($bookings) use (&$sent): void {
                foreach ($bookings as $booking) {
                    if (! $booking->user?->email) {
                        continue;
                    }

                    Mail::to($booking->user->email)
                        ->queue((new BookingCheckoutReminderMail($booking))->afterCommit());

                    $booking->forceFill([
                        'checkout_reminder_sent_at' => now(),
                    ])->save();

                    $sent++;
                }
            });

        $this->info("{$sent} reminder checkout dikirim.");

        return self::SUCCESS;
    }
}
