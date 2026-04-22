<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users|alpha_dash',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'human' => 'accepted',
        ], [
            'human.accepted' => 'Silakan centang "Saya bukan robot"',
        ]);

        if ($request->filled('bot_check')) {
            return back()->withErrors(['email' => 'Akses ditolak.']);
        }

        $formTime = $request->input('form_time', 0);
        if (time() - $formTime < 3) {
            return back()->withErrors(['email' => 'Terlalu cepat. Silakan coba lagi.']);
        }

        $user = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        $user->sendEmailVerificationNotification();

        Auth::login($user);
        return redirect()->route('verification.notice')->with('success', 'Akun berhasil dibuat! Silakan verifikasi email Anda.');
    }
}