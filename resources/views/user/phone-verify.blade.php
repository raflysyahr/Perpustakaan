{{-- resources/views/user/phone-verify.blade.php --}}
@extends('layouts.app')
@section('title', 'Verifikasi Nomor HP')

@section('content')
<div class="max-w-md mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 p-6">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.956 21 7 20.043 7 19V5a2 2 0 012-2z"/>
                </svg>
            </div>
            <h1 class="font-display text-xl font-bold text-ink-900">Verifikasi Nomor HP</h1>
            <p class="text-ink-500 text-sm mt-1">Verifikasi nomor HP untuk keamanan akun</p>
        </div>

        @if($user->phone_verified)
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-center">
                <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="font-semibold text-emerald-700">Nomor HP Terverifikasi</p>
                <p class="text-sm text-emerald-600 mt-1">{{ $user->phone }}</p>
            </div>
        @else
            @if(!$user->phone)
                <form method="POST" action="{{ route('user.phone-verify.send') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-ink-600 mb-1">Nomor HP</label>
                        <input type="tel" name="phone" required placeholder="81234567890"
                            class="w-full px-4 py-3 border border-ink-200 rounded-xl focus:ring-2 focus:ring-primary-400 focus:border-primary-400 outline-none">
                        <p class="text-xs text-ink-400 mt-1">Contoh: 81234567890</p>
                    </div>
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-500 to-primary-700 text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                        Kirim Kode
                    </button>
                </form>
            @else
                <div class="space-y-4">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <p class="text-sm text-amber-700">Kode verifikasi dikirim ke:</p>
                        <p class="font-semibold text-amber-800">{{ $user->phone }}</p>
                    </div>

                    <form method="POST" action="{{ route('user.phone-verify.verify') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-ink-600 mb-1">Kode Verifikasi</label>
                            <input type="text" name="code" required placeholder="XXXXXX" maxlength="6"
                                class="w-full px-4 py-3 text-center text-xl font-mono tracking-widest border border-ink-200 rounded-xl focus:ring-2 focus:ring-primary-400 focus:border-primary-400 outline-none">
                        </div>
                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-500 to-primary-700 text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                            Verifikasi
                        </button>
                    </form>

                    <form method="POST" action="{{ route('user.phone-verify.send') }}">
                        @csrf
                        <input type="hidden" name="phone" value="{{ $user->phone }}">
                        <button type="submit" class="w-full py-2 text-sm text-primary-600 hover:text-primary-700">
                            Kirim Ulang Kode
                        </button>
                    </form>

                    <form method="POST" action="{{ route('user.phone-verify.send') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 text-sm text-ink-500 hover:text-ink-700">
                            Ganti Nomor HP
                        </button>
                    </form>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
