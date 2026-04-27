<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $adminUser = Auth::user();

        return view('admin.settings.index', compact('settings', 'adminUser'));
    }

    public function update(Request $request): RedirectResponse
    {
        $adminUser = Auth::user();

        $validated = $request->validate([
            'admin_name' => ['required', 'string', 'max:120'],
            'admin_email' => ['required', 'email', 'max:190', 'unique:users,email,' . ($adminUser?->id ?? 'null')],
            'admin_phone' => ['nullable', 'string', 'max:30'],
            'admin_photo' => ['nullable', 'image', 'max:2048'],
            'site_name' => ['nullable', 'string', 'max:120'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'site_logo' => ['nullable', 'image', 'max:2048'],
            'site_favicon' => ['nullable', 'image', 'max:1024'],
            'max_upload' => ['required', 'integer', 'min:1', 'max:50'],
            'max_size' => ['required', 'integer', 'min:1', 'max:50'],
            'property_status' => ['required', 'in:auto,approval'],
            'payment_transfer' => ['nullable', 'boolean'],
            'payment_ewallet' => ['nullable', 'boolean'],
            'bank_account' => ['nullable', 'string'],
            'payment_instruction' => ['nullable', 'string', 'max:500'],
            'notify_booking' => ['nullable', 'boolean'],
            'notify_payment' => ['nullable', 'boolean'],
            'notify_user' => ['nullable', 'boolean'],
            'dashboard_notifications' => ['nullable', 'boolean'],
            'user_registration' => ['nullable', 'boolean'],
            'google_login' => ['nullable', 'boolean'],
            'theme' => ['nullable', 'in:light,dark'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        if (! empty($validated['new_password'])) {
            if (! $adminUser || ! Hash::check($request->input('current_password'), $adminUser->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak sesuai.'])->withInput();
            }

            $adminUser->forceFill([
                'password' => Hash::make($validated['new_password']),
            ])->save();
        }

        if ($adminUser) {
            $adminUser->fill([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'phone' => $validated['admin_phone'] ?? null,
            ])->save();
        }

        $booleanKeys = [
            'payment_transfer',
            'payment_ewallet',
            'notify_booking',
            'notify_payment',
            'notify_user',
            'dashboard_notifications',
            'user_registration',
            'google_login',
        ];

        foreach ($booleanKeys as $booleanKey) {
            $validated[$booleanKey] = $request->boolean($booleanKey);
        }

        if ($request->hasFile('site_logo')) {
            $validated['site_logo'] = $request->file('site_logo')->store('settings', 'public');
        }

        if ($request->hasFile('site_favicon')) {
            $validated['site_favicon'] = $request->file('site_favicon')->store('settings', 'public');
        }

        if ($request->hasFile('admin_photo')) {
            if ($adminUser?->profile_photo) {
                Storage::disk('public')->delete($adminUser->profile_photo);
            }

            $photoPath = $request->file('admin_photo')->store('profile-photos', 'public');
            $validated['admin_photo'] = $photoPath;

            if ($adminUser) {
                $adminUser->profile_photo = $photoPath;
                $adminUser->save();
            }
        }

        $settingKeys = [
            'admin_name',
            'admin_email',
            'admin_phone',
            'admin_photo',
            'site_name',
            'site_description',
            'site_logo',
            'site_favicon',
            'max_upload',
            'max_size',
            'property_status',
            'payment_transfer',
            'payment_ewallet',
            'bank_account',
            'payment_instruction',
            'notify_booking',
            'notify_payment',
            'notify_user',
            'dashboard_notifications',
            'user_registration',
            'google_login',
            'theme',
            'primary_color',
        ];

        try {
            foreach ($settingKeys as $settingKey) {
                if (! array_key_exists($settingKey, $validated)) {
                    continue;
                }

                Setting::updateOrCreate(
                    ['key' => $settingKey],
                    ['value' => $validated[$settingKey]]
                );
            }
        } catch (\Throwable $exception) {
            report($exception);

            return back()->with('error', 'Gagal menyimpan pengaturan. Silakan coba lagi.');
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
