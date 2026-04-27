<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $wishlistProperties = $user
            ->wishlistedProperties()
            ->with(['images' => function ($query) {
                $query->orderByDesc('is_cover')->orderBy('sort_order');
            }])
            ->visible()
            ->withPivot('created_at')
            ->orderByPivot('created_at', 'desc')
            ->take(3)
            ->get();

        $recommendations = Property::query()
            ->with(['images' => function ($query) {
                $query->orderByDesc('is_cover')->orderBy('sort_order');
            }])
            ->visible()
            ->latest()
            ->take(3)
            ->get();

        return view('customer.home', [
            'wishlistProperties' => $wishlistProperties,
            'wishlistCount' => $user->wishlistedProperties()->count(),
            'recommendations' => $recommendations,
        ]);
    }
}
