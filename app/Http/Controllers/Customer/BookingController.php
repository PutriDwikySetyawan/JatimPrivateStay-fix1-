<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Mail\BookingPendingMail;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, Property $property): RedirectResponse
    {
        $property->loadMissing('owner');

        if (! $request->user()->isActive()) {
            return back()->withErrors([
                'booking' => 'Akun Anda sedang dinonaktifkan sementara, silakan hubungi admin.',
            ]);
        }

        if (! $property->isBookable()) {
            return back()->withErrors([
                'booking' => 'Properti ini sedang tidak tersedia untuk booking baru.',
            ]);
        }

        $validated = $request->validated();
        $checkinDateTime = Carbon::parse($validated['check_in_date'] . ' ' . $validated['check_in_time'], 'Asia/Jakarta');
        $checkoutDateTime = $checkinDateTime->copy()->addDays((int) $validated['night_count']);

        if ($checkinDateTime->lt(now('Asia/Jakarta'))) {
            return back()
                ->withInput()
                ->withErrors(['check_in_date' => 'Waktu check-in tidak boleh di masa lalu.']);
        }

        $nights = (int) $validated['night_count'];
        $subtotal = $nights * (float) $property->price_per_night;
        $serviceFee = $nights * $this->getServiceFeePerNight();
        $ownerIncome = $subtotal;
        $totalPayment = $subtotal + $serviceFee;
        $paymentProof = $validated['payment_proof']->store('payments', 'public');

        try {
            $booking = DB::transaction(function () use (
                $request,
                $property,
                $checkinDateTime,
                $checkoutDateTime,
                $subtotal,
                $totalPayment,
                $serviceFee,
                $ownerIncome,
                $paymentProof,
                $validated,
                $nights
            ) {
                $hasOverlap = Booking::query()
                    ->where('property_id', $property->id)
                    ->activeForAvailability()
                    ->overlappingSchedule(
                        $checkinDateTime->copy()->timezone(config('app.timezone')),
                        $checkoutDateTime->copy()->timezone(config('app.timezone'))
                    )
                    ->lockForUpdate()
                    ->exists();

                if ($hasOverlap) {
                    throw new \RuntimeException('Jadwal tersebut sudah dibooking oleh customer lain.');
                }

                return Booking::create([
                    'user_id' => $request->user()->id,
                    'property_id' => $property->id,
                    'check_in' => $checkinDateTime->toDateString(),
                    'check_out' => $checkoutDateTime->toDateString(),
                    'checkin_datetime' => $checkinDateTime->copy()->timezone(config('app.timezone')),
                    'checkout_datetime' => $checkoutDateTime->copy()->timezone(config('app.timezone')),
                    'night_count' => $nights,
                    'subtotal' => $subtotal,
                    'total_price' => $totalPayment,
                    'total_payment' => $totalPayment,
                    'service_fee' => $serviceFee,
                    'owner_income' => $ownerIncome,
                    'payment_proof' => $paymentProof,
                    'payment_method' => $validated['payment_method'],
                    'status' => Booking::STATUS_PENDING,
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors(['check_in_date' => $exception->getMessage()]);
        }

        Mail::to($request->user()->email)->queue((new BookingPendingMail($booking->load(['property', 'user'])))->afterCommit());

        return redirect()
            ->route('customer.booking.history')
            ->with('success', 'Booking berhasil dibuat dan menunggu verifikasi admin.');
    }

    public function uploadPayment(Request $request, Booking $booking): RedirectResponse
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        if ($booking->status !== Booking::STATUS_PENDING) {
            return back()->withErrors(['payment_proof' => 'Bukti pembayaran hanya bisa diunggah untuk booking pending.']);
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ]);

        $paymentProof = $validated['payment_proof']->store('payments', 'public');
        $booking->update([
            'payment_proof' => $paymentProof,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diperbarui.');
    }

    public function history(Request $request): View
    {
        Booking::syncCompletedBookings(userId: (int) $request->user()->id);

        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
            ->with([
                'property.images' => function ($query) {
                    $query->orderByDesc('is_cover')->orderBy('sort_order');
                },
                'propertyReview',
                'platformReview',
            ])
            ->latest()
            ->paginate(10);

        $stats = [
            'active' => Booking::where('user_id', $request->user()->id)
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED, Booking::STATUS_ONGOING, Booking::STATUS_LEGACY_CONFIRMED])
                ->count(),
            'history' => Booking::where('user_id', $request->user()->id)->count(),
            'cancelled' => Booking::where('user_id', $request->user()->id)
                ->where('status', Booking::STATUS_CANCELLED)
                ->count(),
        ];

        return view('customer.booking.booking_history', [
            'bookings' => $bookings,
            'stats' => $stats,
        ]);
    }

    private function getServiceFeePerNight(): float
    {
        $settingValue = Setting::query()
            ->where('key', 'booking_service_fee_per_night')
            ->value('value');

        return max(0, (float) ($settingValue ?? 50000));
    }
}
