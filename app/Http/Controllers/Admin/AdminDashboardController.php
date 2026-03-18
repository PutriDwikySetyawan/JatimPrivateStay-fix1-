<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()
            ->where('role', '!=', 'admin')
            ->count();

        $totalProperties = Property::query()->count();
        $totalBookings = Booking::query()->count();

        return view('admin.dashboard', [
            'stats' => [
                'properties' => $totalProperties,
                'users' => $totalUsers,
                'bookings' => $totalBookings,
                'revenue' => 0,
            ],
        ]);
    }
}
