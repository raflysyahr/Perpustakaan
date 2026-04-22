<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
            'human' => 'accepted',
        ], [
            'human.accepted' => 'Silakan centang "Saya bukan robot"',
        ]);

        if ($request->filled('bot_check')) {
            return back()->withErrors(['login' => 'Akses ditolak.']);
        }

        $formTime = $request->input('form_time', 0);
        if (time() - $formTime < 3) {
            return back()->withErrors(['login' => 'Terlalu cepat. Silakan coba lagi.']);
        }

        $ip = $request->ip();
        $ipKey = 'login_ip:' . $ip;
        $attemptsIp = cache()->get($ipKey, 0);
        if ($attemptsIp >= 20) {
            return back()->withErrors(['login' => 'Terlalu banyak percobaan dari IP ini. Coba lagi nanti.']);
        }

        $attempts = $request->session()->get('login_attempts', 0);
        $lockedAt = $request->session()->get('login_locked_at');

        if ($lockedAt && now()->lt($lockedAt)) {
            $seconds = now()->diffInSeconds($lockedAt);
            $minutes = ceil($seconds / 60);
            return back()->withErrors([
                'login' => "Terlalu banyak percobaan login. Coba lagi dalam {$minutes} menit."
            ]);
        } elseif ($lockedAt) {
            $request->session()->forget('login_locked_at');
            $attempts = 0;
        }

        $login = $request->login;
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->forget('login_attempts');
            $request->session()->forget('login_locked_at');
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }

        $attempts++;
        $request->session()->put('login_attempts', $attempts);

        cache()->put($ipKey, $attemptsIp + 1, now()->addMinutes(10));

        if ($attempts >= 5) {
            $lockedAt = now()->addMinutes(1);
            $request->session()->put('login_locked_at', $lockedAt);
            return back()->withErrors([
                'login' => 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.'
            ]);
        }

        $remaining = 5 - $attempts;
        return back()
            ->withErrors(['login' => 'Email/Username atau password salah.'])
            ->with('sisa_percobaan', $remaining);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}