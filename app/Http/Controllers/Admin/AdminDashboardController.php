<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\OwnerRegistration;
use App\Models\PlatformReview;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $approvedBookingStatuses = [Booking::STATUS_APPROVED, Booking::STATUS_LEGACY_CONFIRMED];
        $settledBookingStatuses = [
            Booking::STATUS_APPROVED,
            Booking::STATUS_ONGOING,
            Booking::STATUS_COMPLETED,
            Booking::STATUS_LEGACY_CONFIRMED,
        ];

        $totalUsers = User::query()
            ->where('role', '!=', 'admin')
            ->count();

        $totalProperties = Property::query()->count();
        $totalBookings = Booking::query()->count();
        $approvedBookingsCount = Booking::query()
            ->whereIn('status', $approvedBookingStatuses)
            ->count();
        $rejectedBookingsCount = Booking::query()
            ->whereIn('status', [Booking::STATUS_REJECTED, Booking::STATUS_CANCELLED])
            ->count();
        $pendingOwners = OwnerRegistration::where('status', 'pending')->count();
        $pendingOwnerRegistrations = OwnerRegistration::query()
            ->where('status', 'pending')
            ->latest()
            ->take(6)
            ->get();
        $approvedPropertiesCount = Property::where('status', Property::STATUS_ACTIVE)->count();
        $pendingPropertiesCount = Property::where('status', Property::STATUS_PENDING)->count();
        $rejectedPropertiesCount = Property::where('status', Property::STATUS_INACTIVE)->count();
        $pendingProperties = Property::with('owner')
            ->where('status', Property::STATUS_PENDING)
            ->latest()
            ->take(6)
            ->get();
        $pendingBookingsCount = Booking::query()
            ->where('status', Booking::STATUS_PENDING)
            ->count();
        $latestPendingBookings = Booking::query()
            ->with(['user', 'property'])
            ->where('status', Booking::STATUS_PENDING)
            ->latest()
            ->take(6)
            ->get();
        $adminRevenue = (float) Booking::query()
            ->whereIn('status', $settledBookingStatuses)
            ->sum('service_fee');
        $bookingRevenue = (float) Booking::query()
            ->whereIn('status', $settledBookingStatuses)
            ->sum('subtotal');

        $months = collect(range(5, 1))
            ->map(fn (int $offset) => Carbon::now('Asia/Jakarta')->subMonths($offset)->startOfMonth())
            ->push(Carbon::now('Asia/Jakarta')->startOfMonth())
            ->values();

        $monthlyTrends = $months->map(function (Carbon $month) use ($settledBookingStatuses) {
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            return [
                'label' => $month->translatedFormat('M Y'),
                'bookings' => (int) Booking::query()
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count(),
                'property_revenue' => (float) Booking::query()
                    ->whereIn('status', $settledBookingStatuses)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('subtotal'),
                'commission' => (float) Booking::query()
                    ->whereIn('status', $settledBookingStatuses)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('service_fee'),
            ];
        })->all();

        $topProperties = $this->buildTopProperties($settledBookingStatuses);
        $platformRatingAverage = round((float) (PlatformReview::query()->avg('rating') ?? 0), 1);
        $platformReviews = PlatformReview::query()
            ->with(['user:id,name', 'booking.property:id,name'])
            ->latest()
            ->take(8)
            ->get();
        $lowPlatformReviews = PlatformReview::query()
            ->with(['user:id,name', 'booking.property:id,name'])
            ->whereIn('rating', [1, 2])
            ->latest()
            ->take(6)
            ->get();
        $latestPropertyReviews = PropertyReview::query()
            ->with(['user:id,name', 'property:id,name'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'properties' => $totalProperties,
                'users' => $totalUsers,
                'bookings' => $totalBookings,
                'revenue' => $adminRevenue,
            ],
            'pendingOwners' => $pendingOwners,
            'pendingOwnerRegistrations' => $pendingOwnerRegistrations,
            'pendingProperties' => $pendingProperties,
            'pendingPropertiesCount' => $pendingPropertiesCount,
            'pendingBookingsCount' => $pendingBookingsCount,
            'latestPendingBookings' => $latestPendingBookings,
            'chartData' => [
                'monthly_trends' => $monthlyTrends,
            ],
            'topProperties' => $topProperties,
            'platformRatingAverage' => $platformRatingAverage,
            'platformReviews' => $platformReviews,
            'lowPlatformReviews' => $lowPlatformReviews,
            'latestPropertyReviews' => $latestPropertyReviews,
            'breakdowns' => [
                'bookings' => [
                    'approved' => $approvedBookingsCount,
                    'pending' => $pendingBookingsCount,
                    'rejected' => $rejectedBookingsCount,
                ],
                'properties' => [
                    'approved' => $approvedPropertiesCount,
                    'pending' => $pendingPropertiesCount,
                    'rejected' => $rejectedPropertiesCount,
                ],
                'finance' => [
                    'booking_revenue' => $bookingRevenue,
                    'admin_commission' => $adminRevenue,
                ],
            ],
        ]);
    }

    private function buildTopProperties(array $settledBookingStatuses): Collection
    {
        return Booking::query()
            ->with('property:id,name,city')
            ->whereIn('status', $settledBookingStatuses)
            ->get()
            ->groupBy('property_id')
            ->map(function (Collection $items) {
                /** @var Booking|null $first */
                $first = $items->first();

                return [
                    'property_name' => $first?->property?->name ?? 'Properti',
                    'city' => $first?->property?->city ?? '-',
                    'booking_count' => $items->count(),
                    'property_revenue' => (float) $items->sum('subtotal'),
                    'admin_commission' => (float) $items->sum('service_fee'),
                ];
            })
            ->sortByDesc('booking_count')
            ->take(5)
            ->values();
    }
}
