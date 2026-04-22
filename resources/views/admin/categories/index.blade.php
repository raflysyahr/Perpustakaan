{{-- resources/views/admin/categories/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display text-2xl font-bold text-ink-900">Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary-500 to-primary-700 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-200 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($categories as $cat)
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100 hover-lift">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-lg" style="background-color: {{ $cat->color }}">
                    📚
                </div>
                <div class="flex gap-1.5">
                    <a href="{{ route('admin.categories.edit', $cat) }}" class="p-1.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Yakin hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="p-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            <p class="font-semibold text-ink-800 text-sm">{{ $cat->name }}</p>
            <p class="text-xs text-ink-400 mt-0.5">{{ $cat->books_count }} buku</p>
            @if($cat->description)
                <p class="text-xs text-ink-400 mt-1 line-clamp-2">{{ $cat->description }}</p>
            @endif
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <p class="text-ink-400 text-sm">Belum ada kategori</p>
        </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
</div>
@endsection
