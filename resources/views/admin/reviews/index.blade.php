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
                            <button type="button" onclick="openDeleteReviewModal('{{ route('admin.reviews.destroy', $review) }}', '{{ addslashes($review->user->name) }}', '{{ addslashes($review->book->title) }}')" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded-lg hover:bg-red-200 transition-colors">
                                Hapus
                            </button>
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

    {{-- Modal Hapus Review --}}
    <div id="deleteReviewModal" class="fixed inset-0 z-50 flex items-center justify-center" role="dialog" style="display: none;">
        <div class="absolute inset-0 bg-ink-900/50 backdrop-blur-sm" onclick="closeDeleteReviewModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 p-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="font-display text-xl font-bold text-ink-900 mb-2">Hapus Review</h3>
                <p class="text-ink-600 mb-6">Apakah Anda yakin ingin menghapus review dari <span id="modalReviewUser" class="font-semibold text-ink-800"></span> untuk buku <span id="modalReviewBook" class="font-semibold text-ink-800"></span>?</p>
                <div class="flex gap-3">
                    <button type="button" onclick="closeDeleteReviewModal()" class="flex-1 px-4 py-2.5 border border-ink-300 text-ink-700 font-semibold rounded-xl hover:bg-ink-100 transition-colors">
                        Batal
                    </button>
                    <form id="deleteReviewForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-xl transition-colors">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function openDeleteReviewModal(url, userName, bookTitle) {
            document.getElementById('deleteReviewModal').style.display = 'flex';
            document.getElementById('modalReviewUser').textContent = userName;
            document.getElementById('modalReviewBook').textContent = bookTitle;
            document.getElementById('deleteReviewForm').action = url;
        }

        function closeDeleteReviewModal() {
            document.getElementById('deleteReviewModal').style.display = 'none';
        }
    </script>
    @endpush
@endsection
