<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->where('role', '!=', 'admin')
            ->latest()
            ->get();

        $totalUsers = $users->count();
        $customerActive = $users->where('role', 'customer')->count();
        $ownerPending = $users->where('role', 'owner')->count();
        $ownerActive = 0;

        return view('admin.user.index', [
            'users' => $users,
            'stats' => [
                'total' => $totalUsers,
                'customer_active' => $customerActive,
                'owner_active' => $ownerActive,
                'owner_pending' => $ownerPending,
            ],
        ]);
    }
}
