<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingConfirmedMail;
use App\Mail\BookingRejectedMail;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingMonitoringController extends Controller
{
    public function index(Request $request): View
    {
        Booking::syncCompletedBookings();

        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $bookings = Booking::query()
            ->with(['user', 'property.owner'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('property', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'approved' => Booking::whereIn('status', [Booking::STATUS_APPROVED, Booking::STATUS_LEGACY_CONFIRMED])->count(),
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
            'cancelled' => Booking::where('status', Booking::STATUS_CANCELLED)->count(),
        ];

        return view('admin.booking.monitoring', [
            'bookings' => $bookings,
            'stats' => $stats,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function approve(Booking $booking): RedirectResponse
    {
        $approved = DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::query()
                ->with(['property.owner'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            if ($lockedBooking->status !== Booking::STATUS_PENDING) {
                return false;
            }

            $admin = auth()->user();
            $admin?->increment('balance', (float) $lockedBooking->service_fee_amount);

            $owner = $lockedBooking->property?->owner;
            if ($owner) {
                $owner->increment('balance', (float) $lockedBooking->subtotal_amount);
            }

            $lockedBooking->update(['status' => Booking::STATUS_APPROVED]);

            return true;
        });

        if (! $approved) {
            return back()->with('error', 'Hanya booking pending yang bisa diapprove.');
        }

        $booking->loadMissing(['user', 'property.owner']);
        Mail::to($booking->user->email)->queue((new BookingConfirmedMail($booking->fresh(['property', 'user'])))->afterCommit());

        return back()->with('success', 'Booking berhasil di-approve.');
    }

    public function reject(Booking $booking): RedirectResponse
    {
        if ($booking->status !== Booking::STATUS_PENDING) {
            return back()->with('error', 'Hanya booking pending yang bisa direject.');
        }

        $booking->update(['status' => Booking::STATUS_REJECTED]);
        $booking->loadMissing(['property', 'user']);

        Mail::to($booking->user->email)->queue((new BookingRejectedMail($booking))->afterCommit());

        return back()->with('success', 'Booking berhasil ditolak.');
    }
}
