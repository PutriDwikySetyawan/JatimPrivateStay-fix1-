<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    /**
     * Status booking yang sudah dianggap transaksi riil untuk owner.
     *
     * @return array<int, string>
     */
    private function settledStatuses(): array
    {
        return [
            Booking::STATUS_APPROVED,
            Booking::STATUS_ONGOING,
            Booking::STATUS_COMPLETED,
            Booking::STATUS_LEGACY_CONFIRMED,
        ];
    }

    public function index(): View
    {
        $properties = Property::with(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }])
            ->where('owner_id', Auth::id())
            ->latest()
            ->get();

        return view('owner.dashboard', [
            'properties' => $properties,
            'stats' => [
                'total' => $properties->count(),
                'approved' => $properties->where('status', Property::STATUS_ACTIVE)->count(),
                'pending' => $properties->where('status', Property::STATUS_PENDING)->count(),
                'rejected' => $properties->where('status', Property::STATUS_INACTIVE)->count(),
            ],
        ]);
    }

    public function statistik(Request $request): View
    {
        $ownerId = (int) $request->user()->id;
        $now = Carbon::now('Asia/Jakarta');
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $settledStatuses = $this->settledStatuses();

        Booking::syncCompletedBookings(ownerId: $ownerId);

        $ownerPropertyIds = Property::query()
            ->where('owner_id', $ownerId)
            ->pluck('id');

        $propertiesCount = $ownerPropertyIds->count();

        $bookingsQuery = Booking::query()
            ->with(['property:id,name'])
            ->whereIn('property_id', $ownerPropertyIds);

        $allBookings = $bookingsQuery->get();

        $settledBookings = $allBookings->whereIn('status', $settledStatuses)->values();

        $totalRevenue = $settledBookings->sum(fn (Booking $booking) => (float) $booking->subtotal_amount);
        $totalBookings = $settledBookings->count();

        $daysInMonth = max(1, $now->daysInMonth);
        $totalAvailableNights = $propertiesCount * $daysInMonth;
        $bookedNightsThisMonth = $settledBookings
            ->filter(function (Booking $booking) use ($startOfMonth, $endOfMonth) {
                return $booking->check_in && $booking->check_out
                    && $booking->check_in->lte($endOfMonth)
                    && $booking->check_out->gte($startOfMonth);
            })
            ->sum(function (Booking $booking) use ($startOfMonth, $endOfMonth) {
                $overlapStart = $booking->check_in->copy()->max($startOfMonth);
                $overlapEnd = $booking->check_out->copy()->min($endOfMonth->copy()->addDay());

                return max(0, $overlapStart->diffInDays($overlapEnd));
            });

        $averageOccupancy = $totalAvailableNights > 0
            ? (int) round(min(100, ($bookedNightsThisMonth / $totalAvailableNights) * 100))
            : 0;

        $thisMonthBookings = $settledBookings
            ->filter(fn (Booking $booking) => $booking->created_at && $booking->created_at->between($startOfMonth, $endOfMonth))
            ->count();
        $thisMonthRevenue = $settledBookings
            ->filter(fn (Booking $booking) => $booking->created_at && $booking->created_at->between($startOfMonth, $endOfMonth))
            ->sum(fn (Booking $booking) => (float) $booking->subtotal_amount);
        $thisMonthCancelled = $allBookings
            ->filter(fn (Booking $booking) => in_array($booking->status, [Booking::STATUS_REJECTED, Booking::STATUS_CANCELLED], true))
            ->filter(fn (Booking $booking) => $booking->created_at && $booking->created_at->between($startOfMonth, $endOfMonth))
            ->count();

        $topProperties = $this->buildTopProperties($settledBookings);
        $charts = $this->buildChartsData($ownerPropertyIds, $settledStatuses);

        return view('owner.statistik', [
            'stats' => [
                'revenue' => (float) $totalRevenue,
                'bookings' => $totalBookings,
                'occupancy' => $averageOccupancy,
                'rating' => 0,
            ],
            'monthly' => [
                'revenue' => (float) $thisMonthRevenue,
                'bookings' => $thisMonthBookings,
                'cancelled' => $thisMonthCancelled,
            ],
            'topProperties' => $topProperties,
            'charts' => $charts,
        ]);
    }

    private function buildTopProperties(Collection $approvedBookings): Collection
    {
        return $approvedBookings
            ->groupBy('property_id')
            ->map(function (Collection $items) {
                /** @var Booking $first */
                $first = $items->first();

                return [
                    'property_name' => $first?->property?->name ?? 'Properti',
                    'booking_count' => $items->count(),
                    'revenue' => (float) $items->sum(fn (Booking $booking) => (float) $booking->subtotal_amount),
                ];
            })
            ->sortByDesc('booking_count')
            ->take(3)
            ->values();
    }

    private function buildChartsData(Collection $ownerPropertyIds, array $settledStatuses): array
    {
        $months = collect(range(5, 0))
            ->map(fn (int $offset) => Carbon::now('Asia/Jakarta')->subMonths($offset)->startOfMonth())
            ->values();

        $labels = $months->map(fn (Carbon $month) => $month->translatedFormat('M Y'))->all();

        $bookingCounts = [];
        $revenues = [];

        foreach ($months as $month) {
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $bookingsCount = Booking::query()
                ->whereIn('property_id', $ownerPropertyIds)
                ->whereIn('status', $settledStatuses)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            $revenue = Booking::query()
                ->whereIn('property_id', $ownerPropertyIds)
                ->whereIn('status', $settledStatuses)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('subtotal');

            $bookingCounts[] = (int) $bookingsCount;
            $revenues[] = (float) $revenue;
        }

        return [
            'labels' => $labels,
            'booking_counts' => $bookingCounts,
            'revenues' => $revenues,
        ];
    }
}
