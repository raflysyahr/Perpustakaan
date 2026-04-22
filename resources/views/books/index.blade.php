{{-- resources/views/books/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Koleksi Buku')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="font-display text-3xl font-bold text-ink-900">Koleksi Buku</h1>
        <p class="text-ink-500 text-sm mt-1">{{ $books->total() }} buku ditemukan</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">

        {{-- ===== SIDEBAR FILTERS ===== --}}
        <aside class="lg:w-64 flex-shrink-0" x-data="{ open: false }">
            <button @click="open = !open" class="lg:hidden w-full flex items-center justify-between px-4 py-3 bg-white rounded-xl border border-ink-200 text-sm font-medium mb-3">
                Filter & Urutkan
                <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div class="hidden lg:block" :class="open ? '!block' : ''">
                <form method="GET" action="{{ route('books.index') }}" id="filterForm" class="space-y-4">
                    {{-- Search --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
                        <h3 class="font-semibold text-ink-800 text-sm mb-3">Cari Buku</h3>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul, penulis, ISBN..."
                                class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 focus:ring-2 focus:ring-primary-100 outline-none text-xs bg-white">
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
                        <h3 class="font-semibold text-ink-800 text-sm mb-3">Kategori</h3>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-400" onchange="this.form.submit()">
                                <span class="text-xs text-ink-600 group-hover:text-primary-600 transition-colors">Semua Kategori</span>
                            </label>
                            @foreach($categories as $cat)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-400" onchange="this.form.submit()">
                                <span class="w-2 h-2 rounded-full flex-shrink-0" style="background-color: {{ $cat->color }}"></span>
                                <span class="text-xs text-ink-600 group-hover:text-primary-600 transition-colors">{{ $cat->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Author --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
                        <h3 class="font-semibold text-ink-800 text-sm mb-3">Penulis</h3>
                        <select name="author" onchange="this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-xs bg-white">
                            <option value="">Semua Penulis</option>
                            @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ request('author') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Publisher --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
                        <h3 class="font-semibold text-ink-800 text-sm mb-3">Penerbit</h3>
                        <select name="publisher" onchange="this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-xs bg-white">
                            <option value="">Semua Penerbit</option>
                            @foreach($publishers as $pub)
                            <option value="{{ $pub->id }}" {{ request('publisher') == $pub->id ? 'selected' : '' }}>{{ $pub->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Available Only --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="available" value="1" {{ request('available') ? 'checked' : '' }} class="rounded text-primary-600 focus:ring-primary-400" onchange="this.form.submit()">
                            <span class="text-sm text-ink-700 font-medium">Tersedia Saja</span>
                        </label>
                    </div>

                    {{-- Risk Level --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
                        <h3 class="font-semibold text-ink-800 text-sm mb-3">Tingkat Risiko</h3>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="risk" value="" {{ !request('risk') ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-400" onchange="this.form.submit()">
                                <span class="text-xs text-ink-600">Semua Tingkat</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="risk" value="low" {{ request('risk') == 'low' ? 'checked' : '' }} class="text-green-600 focus:ring-green-400" onchange="this.form.submit()">
                                <span class="text-xs text-green-700">🛡️ Rendah</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="risk" value="medium" {{ request('risk') == 'medium' ? 'checked' : '' }} class="text-orange-600 focus:ring-orange-400" onchange="this.form.submit()">
                                <span class="text-xs text-orange-700">⚠️ Sedang</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="risk" value="high" {{ request('risk') == 'high' ? 'checked' : '' }} class="text-red-600 focus:ring-red-400" onchange="this.form.submit()">
                                <span class="text-xs text-red-700">⛑️ Langka</span>
                            </label>
                        </div>
                    </div>

                    @if(request()->hasAny(['search', 'category', 'author', 'publisher', 'available']))
                    <a href="{{ route('books.index') }}" class="block w-full text-center py-2.5 border border-red-200 text-red-600 text-sm font-medium rounded-xl hover:bg-red-50 transition-colors">
                        Hapus Filter
                    </a>
                    @endif
                </form>
            </div>
        </aside>

        {{-- ===== BOOKS GRID ===== --}}
        <div class="flex-1">
            @if($books->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-ink-100">
                <div class="text-5xl mb-3">🔍</div>
                <h3 class="font-semibold text-ink-700 mb-1">Buku tidak ditemukan</h3>
                <p class="text-sm text-ink-400">Coba kata kunci atau filter yang berbeda</p>
            </div>
            @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($books as $book)
                <a href="{{ route('books.show', $book->slug) }}" class="group block stagger-{{ ($loop->index % 5) + 1 }}">
                    <div class="relative overflow-hidden rounded-xl shadow-md hover-lift bg-white">
                        <img src="{{ $book->cover }}" alt="{{ $book->title }}"
                            class="w-full aspect-[2/3] object-cover transition-transform duration-500 group-hover:scale-105"
                            onerror="this.src='https://placeholder.co/200x300/?text=📚'">

                        {{-- Availability badge --}}
                        <div class="absolute top-2 left-2">
                            <span class="px-1.5 py-0.5 rounded-md text-xs font-bold {{ $book->isAvailable() ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white' }}">
                                {{ $book->isAvailable() ? '✓' : '✗' }}
                            </span>
                        </div>

                        {{-- Hover overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-900/80 via-ink-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col justify-end p-3">
                            <span class="px-2 py-1 bg-primary-500/90 text-white text-xs font-semibold rounded-lg text-center transform translate-y-3 group-hover:translate-y-0 transition-transform duration-300">
                                Lihat Detail
                            </span>
                        </div>
                    </div>
                    <div class="mt-2 px-0.5">
                        <h3 class="text-xs font-semibold text-ink-800 line-clamp-2 leading-snug group-hover:text-primary-600 transition-colors">{{ $book->title }}</h3>
                        <p class="text-xs text-ink-400 mt-0.5 truncate">{{ $book->author->name }}</p>
                        <div class="flex items-center justify-between mt-1">
                            <div class="flex gap-1">
                                <span class="text-xs px-1.5 py-0.5 rounded" style="background-color: {{ $book->category->color }}20; color: {{ $book->category->color }}">{{ $book->category->name }}</span>
                                <span class="text-xs px-1.5 py-0.5 rounded
                                    @if($book->risk_level === 'high') bg-red-100 text-red-700
                                    @elseif($book->risk_level === 'medium') bg-orange-100 text-orange-700
                                    @else bg-green-100 text-green-700
                                    @endif">
                                    ⛑️ {{ $book->risk_label }}
                                </span>
                            </div>
                            <span class="text-xs text-ink-400">{{ $book->available_stock }}/{{ $book->stock }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $books->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
