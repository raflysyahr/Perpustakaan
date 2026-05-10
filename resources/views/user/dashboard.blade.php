{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="font-display text-3xl font-bold text-ink-900">Dashboard</h1>
        <p class="text-ink-500 text-sm mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-lg relative">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-xs">Sedang<br/> Dipinjam</p>
                    <p class="font-display text-3xl font-bold mt-1">{{ $stats['totalLoans'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center absolute touch-none select-none pointer-events-none top-[50%] -translate-y-[50%] right-4">
                    📚
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-5 text-white shadow-lg relative">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-xs">Terlambat</p>
                    <p class="font-display text-3xl font-bold mt-1">{{ $stats['overdue'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center absolute touch-none select-none pointer-events-none top-[50%] -translate-y-[50%] right-4">
                    ⚠️
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-5 text-white shadow-lg relative">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-amber-100 text-xs">Booking <br/> Aktif</p>
                    <p class="font-display text-3xl font-bold mt-1">{{ $stats['totalBookings'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center absolute touch-none select-none pointer-events-none top-[50%] -translate-y-[50%] right-4">
                    📅
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl p-5 text-white shadow-lg relative relative">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-xs">Bookmark <br/>Aktif</p>
                    <p class="font-display text-3xl font-bold mt-1">{{ $stats['totalBookmarks'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center absolute touch-none select-none pointer-events-none top-[50%] -translate-y-[50%] right-4">
                    🔖
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl p-5 text-white shadow-lg relative">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-xs">Wishlist</p>
                    <p class="font-display text-3xl font-bold mt-1">{{ $stats['totalWishlist'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center absolute touch-none select-none pointer-events-none top-[50%] -translate-y-[50%] right-4">
                    💝
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Left: Peminjaman Aktif --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-ink-100 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-ink-900 flex items-center gap-2">
                        <span>📚</span> Peminjaman Aktif
                    </h2>
                    <a href="{{ route('user.loans') }}" class="text-xs text-primary-600 hover:underline">Lihat semua →</a>
                </div>

                @if($activeLoans->isEmpty())
                    <div class="text-center py-8 text-ink-400">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-sm">Tidak ada peminjaman aktif</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($activeLoans->take(5) as $loan)
                        <div class="flex items-center gap-4 p-3 bg-ink-50 rounded-xl">
                            <img src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}"
                                class="w-12 h-16 object-cover rounded-lg"
                                onerror="this.src='https://placeholder.co/48x64/e07710/fff?text=📚'">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-medium text-ink-800 text-sm truncate">{{ $loan->book->title }}</h3>
                                <p class="text-xs text-ink-500">Batas: {{ $loan->due_date->format('d M') }}</p>
                                @if($loan->current_page > 0)
                                    <div class="mt-1">
                                        <div class="flex items-center gap-1 text-xs text-emerald-600">
                                            <span>🔖</span>
                                            <span>{{ $loan->current_page }}/{{ $loan->total_pages ?: $loan->book->total_pages }} ({{ $loan->progress_percent }}%)</span>
                                        </div>
                                        <div class="w-20 h-1.5 bg-ink-200 rounded-full mt-0.5">
                                            <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $loan->progress_percent }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="text-right">
                                @if($loan->status === 'overdue')
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full font-medium">Terlambat</span>
                                @else
                                    <span class="text-xs text-ink-500">{{ $loan->days_remaining }} hari</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Booking --}}
            <div class="bg-white rounded-2xl shadow-sm border border-ink-100 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-ink-900 flex items-center gap-2">
                        <span>📅</span> Booking
                    </h2>
                    <a href="{{ route('user.bookings') }}" class="text-xs text-primary-600 hover:underline">Lihat semua →</a>
                </div>

                @if($bookings->isEmpty())
                    <div class="text-center py-8 text-ink-400">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-sm">Tidak ada booking aktif</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($bookings as $booking)
                        <div class="flex items-center gap-4 p-3 bg-amber-50 rounded-xl border border-amber-100">
                            <img src="{{ $booking->book->cover }}" alt="{{ $booking->book->title }}"
                                class="w-12 h-16 object-cover rounded-lg"
                                onerror="this.src='https://placeholder.co/48x64/e07710/fff?text=📚'">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-medium text-ink-800 text-sm truncate">{{ $booking->book->title }}</h3>
                                <p class="text-xs text-amber-600 mt-0.5">
                                    @if($booking->status === 'active')
                                        🎯 Booking aktif! Segera pinjam
                                    @else
                                        ⏳ Dalam antrian
                                    @endif
                                </p>
                            </div>
                            <form method="POST" action="{{ route('user.booking.cancel', $booking) }}">
                                @csrf
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700">Batal</button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Bookmark & Quick Actions --}}
        <div class="space-y-6">
            {{-- Bookmark --}}
            <div class="bg-white rounded-2xl shadow-sm border border-ink-100 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-ink-900 flex items-center gap-2">
                        <span>🔖</span> Bookmark
                    </h2>
                </div>

                @if($loansWithBookmark->isEmpty())
                    <div class="text-center py-6 text-ink-400">
                        <div class="text-3xl mb-2">📖</div>
                        <p class="text-sm">Belum ada bookmark</p>
                        <p class="text-xs mt-1">Update progreso baca di halaman peminjaman</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($loansWithBookmark as $loan)
                        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100">
                            <h3 class="font-medium text-ink-800 text-sm truncate">{{ $loan->book->title }}</h3>
                            <div class="mt-2">
                                <div class="flex justify-between text-xs text-ink-600 mb-1">
                                    <span>Halaman {{ $loan->current_page }}</span>
                                    <span>{{ $loan->progress_percent }}%</span>
                                </div>
                                <div class="h-2 bg-ink-200 rounded-full overflow-hidden">
                                    <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $loan->progress_percent }}%"></div>
                                </div>
                            </div>
                            @if($loan->bookmark_notes)
                                <p class="text-xs text-ink-500 mt-2 italic">"{{ $loan->bookmark_notes }}"</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-2xl shadow-sm border border-ink-100 p-5 dark:bg-gray-800 dark:border-gray-700">
                <h2 class="font-semibold text-ink-900 dark:text-gray-100 mb-4">Aksi Cepat</h2>
                <div class="space-y-2">
                    <a href="{{ route('books.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <span class="text-lg">📚</span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Jelajahi Buku</span>
                    </a>
                    <a href="{{ route('user.loans') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <span class="text-lg">📋</span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Riwayat Peminjaman</span>
                    </a>
                    <a href="{{ route('user.profile') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <span class="text-lg">👤</span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Profil Saya</span>
                    </a>
                    <a href="{{ route('user.wishlist') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <span class="text-lg">💝</span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Wishlist Saya</span>
                    </a>
                </div>
            </div>

            {{-- Wishlist Preview --}}
            <div class="bg-white rounded-2xl shadow-sm border border-ink-100 p-5 dark:bg-gray-800 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-ink-900 dark:text-gray-100 flex items-center gap-2">
                        <span>💝</span> Wishlist
                    </h2>
                    <a href="{{ route('user.wishlist') }}" class="text-xs text-primary-600 hover:underline">Lihat semua →</a>
                </div>

                @if($wishlists->isEmpty())
                    <div class="text-center py-6 text-ink-400">
                        <div class="text-3xl mb-2">💝</div>
                        <p class="text-sm">Wishlist masih kosong</p>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach($wishlists as $wishlist)
                        <a href="{{ route('books.show', $wishlist->book) }}" class="flex items-center gap-3 p-2 bg-pink-50 dark:bg-pink-900/20 rounded-xl border border-pink-100 dark:border-pink-800">
                            <img src="{{ $wishlist->book->cover }}" alt="{{ $wishlist->book->title }}"
                                class="w-8 h-10 object-cover rounded"
                                onerror="this.src='https://placeholder.co/32x40/e07710/fff?text=📚'">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-xs font-medium text-ink-800 dark:text-gray-200 truncate">{{ $wishlist->book->title }}</h3>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
