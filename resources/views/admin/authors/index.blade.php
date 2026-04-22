{{-- resources/views/admin/authors/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Manajemen Penulis')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display text-2xl font-bold text-ink-900">Penulis</h1>
        <a href="{{ route('admin.authors.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary-500 to-primary-700 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-200 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Penulis
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-x-scroll">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-ink-50 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Foto</th>
                    <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Nama</th>
                    <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Bio</th>
                    <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Jumlah Buku</th>
                    <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-200">
                @forelse($authors as $author)
                <tr class="hover:bg-ink-50/50 transition-colors">
                    <td class="px-5 py-3.5">
                        @if($author->photo)
                            <img src="{{asset('/storage/'.$author->photo) }}" alt="{{ $author->name }}" class="w-10 h-10 rounded-full object-cover border border-ink-200">
                        @else
                            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-bold text-sm border border-primary-200">
                                {{ strtoupper(substr($author->name, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 font-medium text-ink-800 text-xs">{{ $author->name }}</td>
                    <td class="px-5 py-3.5 text-xs text-ink-500 max-w-[250px] truncate">{{ $author->bio ?? '—' }}</td>
                    <td class="px-5 py-3.5">
                        <a href="{{ route('books.index', ['author' => $author->id]) }}" class="text-xs text-primary-600 font-medium hover:underline">{{ $author->books_count }} buku</a>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.authors.edit', $author) }}" class="p-1.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.authors.destroy', $author) }}" onsubmit="return confirm('Yakin hapus penulis ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-ink-400">Belum ada penulis</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-ink-100">{{ $authors->links() }}</div>
    </div>
</div>
@endsection
