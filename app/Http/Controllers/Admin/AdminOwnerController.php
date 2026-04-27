<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OwnerRegistration;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminOwnerController extends Controller
{
    public function index(Request $request): View
    {
        $owners = User::query()
            ->withCount('properties')
            ->where('role', 'owner')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->string('search'));

                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.owner.index', [
            'owners' => $owners,
            'stats' => [
                'total' => User::where('role', 'owner')->count(),
                'active' => User::where('role', 'owner')->where('status', User::STATUS_ACTIVE)->count(),
                'inactive' => User::where('role', 'owner')->where('status', User::STATUS_INACTIVE)->count(),
                'pending_requests' => OwnerRegistration::where('status', 'pending')->count(),
            ],
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'owner', 404);

        $user->load(['properties' => function ($query) {
            $query->latest();
        }]);

        return view('admin.owner.show', [
            'owner' => $user,
            'propertyStats' => [
                'total' => $user->properties->count(),
                'active' => $user->properties->where('status', Property::STATUS_ACTIVE)->count(),
                'inactive' => $user->properties->where('status', Property::STATUS_INACTIVE)->count(),
                'pending' => $user->properties->where('status', Property::STATUS_PENDING)->count(),
            ],
        ]);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'owner', 404);

        $action = $request->input('action');
        if (! in_array($action, ['activate', 'deactivate'], true)) {
            return back()->with('error', 'Aksi status tidak valid.');
        }

        if ((int) Auth::id() === (int) $user->id) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun sendiri.');
        }

        DB::transaction(function () use ($user, $action) {
            if ($action === 'deactivate') {
                $user->update(['status' => User::STATUS_INACTIVE]);
                $user->properties()->update(['status' => Property::STATUS_INACTIVE]);

                return;
            }

            $user->update(['status' => User::STATUS_ACTIVE]);
        });

        return back()->with(
            'success',
            $action === 'activate'
                ? 'Owner berhasil diaktifkan kembali. Properti dapat diaktifkan manual oleh admin.'
                : 'Owner berhasil dinonaktifkan dan semua propertinya ikut dinonaktifkan.'
        );
    }
}
