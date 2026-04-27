<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return Socialite::driver('google')
            ->with([
                'prompt' => 'select_account',
            ])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            if ($request->has('error')) {
                return redirect()->route('login')->with('error', 'Akses Google ditolak.');
            }

            if (!$request->has('code')) {
                return redirect()->route('login')->with('error', 'Login Google dibatalkan.');
            }

            $googleUser = Socialite::driver('google')->user();

            $user = User::query()
                ->where('google_id', $googleUser->id)
                ->orWhere('email', $googleUser->email)
                ->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    'role' => 'customer',
                    'status' => User::STATUS_ACTIVE,
                    'password' => Hash::make(Str::random(40)),
                ]);
            }

            if ($user->status !== User::STATUS_ACTIVE) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan sementara, silakan hubungi admin.',
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->route($this->dashboardRouteForRole((string) $user->role));
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Login Google gagal. Silakan coba lagi.');
        }
    }

    private function dashboardRouteForRole(string $role): string
    {
        return match ($role) {
            'admin' => 'admin.dashboard',
            'owner' => 'owner.dashboard',
            default => 'customer.dashboard',
        };
    }
}
