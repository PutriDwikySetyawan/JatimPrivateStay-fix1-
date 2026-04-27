<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function show(Property $property): View
    {
        $property->loadMissing('owner');

        if (! $property->isBookable()) {
            abort(404);
        }

        $property->load(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }]);

        $activeBookings = Booking::query()
            ->where('property_id', $property->id)
            ->activeForAvailability()
            ->get(['check_in', 'check_out', 'checkin_datetime', 'checkout_datetime']);

        $bookedDates = [];
        $bookedSlots = $activeBookings->map(function (Booking $booking) use (&$bookedDates) {
            $cursor = Carbon::parse($booking->check_in)->startOfDay();
            $end = Carbon::parse($booking->check_out)->startOfDay();

            while ($cursor->lt($end)) {
                $bookedDates[] = $cursor->toDateString();
                $cursor->addDay();
            }

            return [
                'checkin_datetime' => $booking->checkin_datetime?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
                'checkout_datetime' => $booking->checkout_datetime?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
                'label' => sprintf(
                    '%s %s WIB - %s %s WIB',
                    $booking->checkin_datetime?->timezone('Asia/Jakarta')->format('d M Y') ?? '-',
                    $booking->checkin_datetime?->timezone('Asia/Jakarta')->format('H:i') ?? '-',
                    $booking->checkout_datetime?->timezone('Asia/Jakarta')->format('d M Y') ?? '-',
                    $booking->checkout_datetime?->timezone('Asia/Jakarta')->format('H:i') ?? '-'
                ),
            ];
        })->values();

        $serviceFeePerNight = max(0, (float) (Setting::where('key', 'booking_service_fee_per_night')->value('value') ?? 50000));
        $paymentSettings = Setting::query()
            ->whereIn('key', ['bank_account', 'payment_instruction'])
            ->pluck('value', 'key')
            ->toArray();

        return view('customer.payment.payment_page', [
            'property' => $property,
            'bookedDates' => array_values(array_unique($bookedDates)),
            'bookedSlots' => $bookedSlots,
            'serviceFeePerNight' => $serviceFeePerNight,
            'paymentSettings' => $paymentSettings,
        ]);
    }
}
