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
            return back()->with('error', msg('nomor_hp_tidak_valid'));
        }

        $user->update(['phone' => $request->phone]);
        $user->sendPhoneVerificationCode();

        return back()->with('success', msg('kode_verifikasi_dikirim'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6'
        ]);

        $user = Auth::user();

        if (strtoupper($request->code) !== strtoupper($user->phone_verify_code)) {
            return back()->with('error', msg('kode_verifikasi_salah'));
        }

        if (!$user->phone_verify_expires_at || !$user->phone_verify_expires_at->isFuture()) {
            return back()->with('error', msg('kode_verifikasi_expired'));
        }

        $user->update([
            'phone_verified' => true,
            'phone_verify_code' => null,
            'phone_verify_expires_at' => null,
        ]);

        return back()->with('success', msg('nomor_hp_berhasil_diverifikasi'));
    }

    public function resend()
    {
        $user = Auth::user();

        if (!$user->phone) {
            return back()->with('error', msg('masukkan_nomor_hp'));
        }

        $user->sendPhoneVerificationCode();

        return back()->with('success', msg('kode_verifikasi_baru_dikirim'));
    }
}
