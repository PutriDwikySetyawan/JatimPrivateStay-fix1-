<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'night_count')) {
                $table->unsignedInteger('night_count')->default(1)->after('check_out');
            }

            if (! Schema::hasColumn('bookings', 'checkin_datetime')) {
                $table->dateTime('checkin_datetime')->nullable()->after('night_count');
            }

            if (! Schema::hasColumn('bookings', 'checkout_datetime')) {
                $table->dateTime('checkout_datetime')->nullable()->after('checkin_datetime');
            }

            if (! Schema::hasColumn('bookings', 'checkout_reminder_sent_at')) {
                $table->dateTime('checkout_reminder_sent_at')->nullable()->after('checkout_datetime');
            }

            if (! Schema::hasColumn('bookings', 'completed_at')) {
                $table->dateTime('completed_at')->nullable()->after('checkout_reminder_sent_at');
            }
        });

        DB::table('bookings')
            ->select(['id', 'check_in', 'check_out', 'created_at'])
            ->orderBy('id')
            ->chunkById(100, function ($bookings): void {
                foreach ($bookings as $booking) {
                    $checkInDate = $booking->check_in ? Carbon::parse($booking->check_in) : null;
                    $checkOutDate = $booking->check_out ? Carbon::parse($booking->check_out) : null;

                    if (! $checkInDate || ! $checkOutDate) {
                        continue;
                    }

                    $createdAt = $booking->created_at ? Carbon::parse($booking->created_at, 'Asia/Jakarta') : null;
                    $time = $createdAt?->format('H:i:s') ?? '14:00:00';

                    $checkinDateTime = Carbon::parse($checkInDate->format('Y-m-d') . ' ' . $time, 'Asia/Jakarta');
                    $checkoutDateTime = Carbon::parse($checkOutDate->format('Y-m-d') . ' ' . $time, 'Asia/Jakarta');

                    DB::table('bookings')
                        ->where('id', $booking->id)
                        ->update([
                            'night_count' => max(1, $checkInDate->diffInDays($checkOutDate)),
                            'checkin_datetime' => $checkinDateTime->copy()->timezone(config('app.timezone'))->format('Y-m-d H:i:s'),
                            'checkout_datetime' => $checkoutDateTime->copy()->timezone(config('app.timezone'))->format('Y-m-d H:i:s'),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('bookings', 'completed_at') ? 'completed_at' : null,
                Schema::hasColumn('bookings', 'checkout_reminder_sent_at') ? 'checkout_reminder_sent_at' : null,
                Schema::hasColumn('bookings', 'checkout_datetime') ? 'checkout_datetime' : null,
                Schema::hasColumn('bookings', 'checkin_datetime') ? 'checkin_datetime' : null,
                Schema::hasColumn('bookings', 'night_count') ? 'night_count' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
