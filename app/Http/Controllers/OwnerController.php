<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class OwnerController extends Controller
{
    public function approve($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->status = User::STATUS_ACTIVE;
        $user->save();

        try {
            Mail::raw(
                "Halo, pengajuan Anda sebagai owner di JatimPrivateStay telah disetujui.\n" .
                "Sekarang Anda sudah bisa login dan mulai mengelola properti Anda.\n" .
                "Terima kasih telah bergabung bersama kami.",
                function ($message) use ($user) {
                    $message->from('jatimprivatestay@gmail.com', 'JatimPrivateStay');
                    $message->to($user->email)
                        ->subject('Pengajuan Owner Disetujui');
                }
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', 'Berhasil memproses pengajuan owner');
    }

    public function reject($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->status = User::STATUS_INACTIVE;
        $user->save();

        try {
            Mail::raw(
                "Mohon maaf, pengajuan Anda sebagai owner di JatimPrivateStay belum dapat kami setujui saat ini.\n" .
                "Silakan periksa kembali data atau properti yang Anda ajukan, lalu coba ajukan kembali.",
                function ($message) use ($user) {
                    $message->from('jatimprivatestay@gmail.com', 'JatimPrivateStay');
                    $message->to($user->email)
                        ->subject('Pengajuan Owner Ditolak');
                }
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', 'Berhasil memproses pengajuan owner');
    }
}
