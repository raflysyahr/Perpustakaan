{{-- resources/views/admin/books/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Manajemen Buku')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink-900">Manajemen Buku</h1>
            <p class="text-ink-500 text-sm mt-0.5">
                <span class="inline-flex items-center gap-1">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                    {{ \App\Models\Book::where('available_stock', '>', 0)->count() }} tersedia
                </span>
                <span class="mx-2 text-ink-300">|</span>
                {{ \App\Models\Book::count() }} total buku
                <span class="mx-2 text-ink-300">|</span>
                <span class="inline-flex items-center gap-1">
                    <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    {{ \App\Models\Book::where('is_featured', true)->count() }} unggulan
                </span>
            </p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-700 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-200 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Buku
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, ISBN, penulis..."
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 focus:ring-2 focus:ring-primary-100 outline-none text-sm bg-white">
            </div>

            <select name="category" class="px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm bg-white min-w-[140px]">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Category::all() as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" class="px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm bg-white min-w-[120px]">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <label class="flex items-center gap-2 px-3 py-2.5 bg-amber-50 border border-amber-200 rounded-xl cursor-pointer hover:bg-amber-100 transition-colors">
                <input type="checkbox" name="featured" value="1" {{ request('featured') ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-500 focus:ring-amber-400">
                <span class="text-sm font-medium text-amber-700 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Unggulan
                </span>
            </label>

            @if(request()->has('search') || request()->has('category') || request()->has('status') || request()->has('featured'))
                <a href="{{ route('admin.books.index') }}" class="px-3 py-2.5 bg-red-50 border border-red-200 rounded-xl text-sm font-medium text-red-600 hover:bg-red-100 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Books Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ink-50 text-left">
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Buku</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Penerbit</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Tahun</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider text-center">Stok</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider text-center">Risiko</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider text-center">Label</th>
                        <th class="px-4 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-200">
                    @forelse(\App\Models\Book::with(['author','publisher','category'])
                        ->when(request('search'), fn($q) => $q->where(fn($qq) => $qq->where('title','like','%'.request('search').'%')->orWhere('isbn','like','%'.request('search').'%')->orWhereHas('author', fn($a) => $a->where('name','like','%'.request('search').'%'))))
                        ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
                        ->when(request('status') == 'active', fn($q) => $q->where('is_active', true))
                        ->when(request('status') == 'inactive', fn($q) => $q->where('is_active', false))
                        ->when(request('featured'), fn($q) => $q->where('is_featured', true))
                        ->orderBy('created_at', 'desc')
                        ->paginate(15) as $book)
                    <tr class="hover:bg-ink-50/50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $book->cover }}" alt="{{ $book->title }}" class="w-10 h-14 object-cover rounded-lg shadow-sm flex-shrink-0"
                                    onerror="this.src='https://placeholder.co/40x56/e07710/fff?text=📚'">
                                <div class="min-w-0">
                                    <p class="font-medium text-ink-800 text-xs line-clamp-2 hover:text-primary-600 cursor-pointer">{{ $book->title }}</p>
                                    <p class="text-ink-400 text-xs truncate">{{ $book->author->name }}</p>
                                    @if($book->isbn)
                                        <p class="text-ink-300 text-xs font-mono">ISBN: {{ $book->isbn }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-ink-600">{{ $book->publisher->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-lg text-xs font-medium bg-ink-100 text-ink-700">
                                {{ $book->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-ink-500">{{ $book->publish_year }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-xs font-bold {{ $book->available_stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $book->available_stock }}
                                </span>
                                <span class="text-xs text-ink-300">/ {{ $book->stock }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-lg text-xs font-medium
                                @if($book->risk_level === 'high') bg-red-100 text-red-700 border border-red-300
                                @elseif($book->risk_level === 'medium') bg-orange-100 text-orange-700 border border-orange-300
                                @else bg-green-100 text-green-700 border border-green-300
                                @endif">
                                ⛑️ {{ $book->risk_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                @if($book->is_featured)
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-xs rounded-full font-medium flex items-center gap-0.5" title="Buku Unggulan">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        Unggulan
                                    </span>
                                @endif
                                @if(!$book->is_active)
                                    <span class="px-2 py-0.5 bg-ink-100 text-ink-500 text-xs rounded-full font-medium">Nonaktif</span>
                                @endif
                                @if($book->available_stock == 0)
                                    <span class="px-2 py-0.5 bg-red-100 text-red-600 text-xs rounded-full font-medium">Habis</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.books.edit', $book) }}" class="p-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Yakin hapus buku &quot;{{ addslashes($book->title) }}&quot;?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-ink-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <p class="text-ink-400 text-sm font-medium">Tidak ada buku ditemukan</p>
                                <a href="{{ route('admin.books.create') }}" class="mt-2 text-xs text-primary-600 hover:text-primary-700">+ Tambah buku baru</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(\App\Models\Book::count() > 15)
            <div class="px-4 py-3 border-t border-ink-100 flex items-center justify-between">
                <p class="text-xs text-ink-500">
                    Menampilkan {{ \App\Models\Book::count() > 15 ? '15' : \App\Models\Book::count() }} dari {{ \App\Models\Book::count() }} buku
                </p>
                <div class="pagination">
                    {{ \App\Models\Book::with(['author','publisher','category'])
                        ->when(request('search'), fn($q) => $q->where('title','like','%'.request('search').'%'))
                        ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
                        ->when(request('status') == 'active', fn($q) => $q->where('is_active', true))
                        ->when(request('featured'), fn($q) => $q->where('is_featured', true))
                        ->paginate(15)->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
