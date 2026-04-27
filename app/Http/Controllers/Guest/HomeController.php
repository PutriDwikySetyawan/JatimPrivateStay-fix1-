<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\PlatformReview;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProperties = Property::query()
            ->with([
                'owner:id,name,status',
                'images' => function ($query) {
                $query->orderByDesc('is_cover')->orderBy('sort_order');
                },
            ])
            ->visible()
            ->orderByDesc('rating_avg')
            ->orderByDesc('rating_count')
            ->latest()
            ->take(6)
            ->get();

        $platformReviews = PlatformReview::query()
            ->with(['user:id,name', 'booking.property:id,name,city'])
            ->latest()
            ->take(3)
            ->get();

        return view('guest.home', [
            'featuredProperties' => $featuredProperties,
            'trustStats' => [
                'active_properties' => Property::query()->visible()->count(),
                'verified_owners' => User::query()
                    ->where('role', 'owner')
                    ->where('status', User::STATUS_ACTIVE)
                    ->count(),
                'property_reviews' => PropertyReview::query()->count(),
                'platform_review_average' => round((float) (PlatformReview::query()->avg('rating') ?? 0), 1),
                'platform_review_count' => PlatformReview::query()->count(),
            ],
            'platformReviews' => $platformReviews,
        ]);
    }
}
