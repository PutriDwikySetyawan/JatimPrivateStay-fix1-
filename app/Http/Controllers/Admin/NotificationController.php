<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OwnerRegistration;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $pendingOwners = OwnerRegistration::where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $allNotifications = $pendingOwners->map(function ($owner) {
            return [
                'type' => 'owner_pending',
                'title' => 'Owner Pending: ' . $owner->name,
                'body' => $owner->email . ' • ' . ($owner->phone ?? '-'),
                'time' => $owner->created_at,
                'link' => route('admin.owner.pending'),
            ];
        });

        return view('admin.notification.index', [
            'pendingOwners' => $pendingOwners,
            'allNotifications' => $allNotifications,
        ]);
    }
}
