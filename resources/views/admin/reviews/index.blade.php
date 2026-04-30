{{-- resources/views/admin/reviews/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Review')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink-900">Kelola Review</h1>
            <p class="text-ink-500 text-sm mt-0.5">{{ \App\Models\Review::count() }} total review</p>
        </div>
    </div>

    {{-- Search --}}
    <form method="GET" class="mb-6">
        <div class="relative max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku atau nama user..."
                class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 focus:ring-2 focus:ring-primary-100 outline-none text-sm bg-white">
        </div>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-hidden">
        @if($reviews->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ink-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">User</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Buku</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Rating</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Review</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Tanggal</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach($reviews as $review)
                    <tr class="hover:bg-ink-50/30 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" 
                                    class="w-8 h-8 rounded-full object-cover">
                                <div>
                                    <p class="font-medium text-ink-800 text-xs">{{ $review->user->name }}</p>
                                    <p class="text-ink-400 text-xs">{{ '@'.$review->user->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-ink-800 text-xs">{{ $review->book->title }}</p>
                            <p class="text-ink-400 text-xs">{{ $review->book->author->name }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="text-yellow-400 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($review->review)
                                <p class="text-ink-600 text-xs max-w-xs truncate">{{ $review->review }}</p>
                            @else
                                <span class="text-ink-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-ink-500 text-xs">{{ $review->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Yakin ingin menghapus review ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded-lg hover:bg-red-200 transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-ink-100">
            {{ $reviews->links() }}
        </div>
        @else
        <div class="p-8 text-center">
            <div class="text-5xl mb-3">📭</div>
            <h3 class="font-semibold text-ink-700 mb-1">Tidak ada review</h3>
            <p class="text-sm text-ink-400">Review akan muncul setelah user memberi penilaian buku.</p>
        </div>
        @endif
    </div>
</div>
@endsection
