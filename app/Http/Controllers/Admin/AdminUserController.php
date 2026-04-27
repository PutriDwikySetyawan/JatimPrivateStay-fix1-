<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->where('role', 'customer')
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

        return view('admin.user.index', [
            'users' => $users,
            'stats' => [
                'total' => User::where('role', 'customer')->count(),
                'active' => User::where('role', 'customer')->where('status', User::STATUS_ACTIVE)->count(),
                'inactive' => User::where('role', 'customer')->where('status', User::STATUS_INACTIVE)->count(),
            ],
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'customer', 404);

        $user->load(['bookings.property', 'propertyReviews.property']);

        return view('admin.user.show', [
            'user' => $user,
        ]);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $action = $request->input('action');

        if (! in_array($action, ['activate', 'deactivate'], true)) {
            return back()->with('error', 'Aksi status tidak valid.');
        }

        if ($user->role !== 'customer') {
            return back()->with('error', 'Hanya akun customer yang dapat dikelola di halaman ini.');
        }

        if ((int) Auth::id() === (int) $user->id) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun sendiri.');
        }

        $user->status = $action === 'activate' ? User::STATUS_ACTIVE : User::STATUS_INACTIVE;
        $user->save();

        return back()->with(
            'success',
            $action === 'activate' ? 'Akun user berhasil diaktifkan.' : 'Akun user berhasil dinonaktifkan.'
        );
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->role !== 'customer') {
            return back()->with('error', 'Hanya akun customer yang dapat dihapus di halaman ini.');
        }

        if ((int) Auth::id() === (int) $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        DB::transaction(function () use ($user): void {
            DB::table('sessions')->where('user_id', $user->id)->delete();

            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->delete();
        });

        return redirect()
            ->route('admin.user')
            ->with('success', 'Akun user berhasil dihapus permanen.');
    }
}
