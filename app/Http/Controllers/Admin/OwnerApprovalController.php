<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OwnerRegistrationApproved;
use App\Mail\OwnerRegistrationRejected;
use App\Models\OwnerRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class OwnerApprovalController extends Controller
{
    public function index(): View
    {
        $owners = OwnerRegistration::where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.owner.pending', compact('owners'));
    }

    public function approve(Request $request, OwnerRegistration $owner): RedirectResponse
    {
        if ($owner->status !== 'pending') {
            return back()->with('error', 'Status pengajuan sudah diproses.');
        }

        if (User::where('email', $owner->email)->exists()) {
            return back()->with('error', 'Email sudah terdaftar sebagai user.');
        }

        DB::transaction(function () use ($owner, $request) {
            User::create([
                'name' => $owner->name,
                'email' => $owner->email,
                'status' => User::STATUS_ACTIVE,
                'role' => 'owner',
                'password' => $owner->password,
            ]);

            $owner->status = 'approved';
            $owner->approved_at = now();
            $owner->rejected_at = null;
            $owner->admin_note = $request->input('admin_note');
            $owner->save();
        });

        Mail::to($owner->email)->send(new OwnerRegistrationApproved($owner));

        return back()->with('success', 'Owner berhasil disetujui dan email terkirim.');
    }

    public function reject(Request $request, OwnerRegistration $owner): RedirectResponse
    {
        if ($owner->status !== 'pending') {
            return back()->with('error', 'Status pengajuan sudah diproses.');
        }

        $request->validate([
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $owner->status = 'rejected';
        $owner->rejected_at = now();
        $owner->admin_note = $request->input('admin_note');
        $owner->save();

        try {
            Mail::to($owner->email)->send(new OwnerRegistrationRejected($owner));
        } catch (\Throwable $e) {
            Log::warning('Failed to send owner rejection email', [
                'owner_registration_id' => $owner->id,
                'owner_email' => $owner->email,
                'error' => $e->getMessage(),
            ]);

            return back()->with('warning', 'Pengajuan owner ditolak, tapi email gagal dikirim.');
        }

        return back()->with('success', 'Pengajuan owner ditolak dan email terkirim.');
    }
}
