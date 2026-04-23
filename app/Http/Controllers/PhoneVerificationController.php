<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhoneVerificationController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('user.phone-verify', compact('user'));
    }

    public function sendCode(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:20'
        ]);

        $user = Auth::user();

        // Check if phone is from temporary service
        if (User::isTemporaryPhone($request->phone)) {
            return back()->with('error', 'Nomor HP tidak valid. Silakan gunakan nomor HP aktif.');
        }

        $user->update(['phone' => $request->phone]);
        $user->sendPhoneVerificationCode();

        return back()->with('success', 'Kode verifikasi telah dikirim ke nomor HP Anda.');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6'
        ]);

        $user = Auth::user();

        if (strtoupper($request->code) !== strtoupper($user->phone_verify_code)) {
            return back()->with('error', 'Kode verifikasi salah.');
        }

        if (!$user->phone_verify_expires_at || !$user->phone_verify_expires_at->isFuture()) {
            return back()->with('error', 'Kode verifikasi sudah expired. Silakan minta kode baru.');
        }

        $user->update([
            'phone_verified' => true,
            'phone_verify_code' => null,
            'phone_verify_expires_at' => null,
        ]);

        return back()->with('success', 'Nomor HP berhasil diverifikasi!');
    }

    public function resend()
    {
        $user = Auth::user();

        if (!$user->phone) {
            return back()->with('error', 'Silakan masukkan nomor HP terlebih dahulu.');
        }

        $user->sendPhoneVerificationCode();

        return back()->with('success', 'Kode verifikasi baru telah dikirim.');
    }
}
