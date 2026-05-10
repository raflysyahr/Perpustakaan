{{-- resources/views/admin/books/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Buku')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-primary-600 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Buku
    </a>

    <div class="mb-6">
        <h1 class="font-display text-2xl font-bold text-ink-900">Edit Buku</h1>
        <p class="text-ink-500 text-sm mt-0.5">Perbarui informasi buku</p>
    </div>

    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" x-data="bookForm()" files="true">
        @csrf @method('PUT')

        <div class="grid lg:grid-cols-4 gap-6">
            {{-- Left: Cover --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100 sticky top-24">
                    <h3 class="font-semibold text-ink-800 text-sm mb-4">Sampul Buku</h3>
                    <div class="relative" x-data="{ dragging: false }">
                        <template x-if="!previewUrl && !currentCover">
                            <div class="aspect-[2/3] bg-ink-50 rounded-xl border-2 border-dashed border-ink-200 flex flex-col items-center justify-center cursor-pointer hover:border-primary-400"
                                @click="$refs.coverInput.click()">
                                <svg class="w-10 h-10 text-ink-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-xs text-ink-400 text-center truncate max-w-[150px] block">Klik untuk upload</p>
                            </div>
                        </template>

                        <div class="aspect-[2/3] rounded-xl overflow-hidden group cursor-pointer"
                            :class="previewUrl || currentCover ? 'block' : 'hidden'"
                            @click="$refs.coverInput.click()">
                            <img :src="previewUrl || currentCover" class="w-full h-full object-cover" id="coverPreview">
                            <div class="absolute inset-0 bg-ink-900/0 group-hover:bg-ink-900/50 transition-all flex items-center justify-center">
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center gap-2">
                                    <button type="button" class="p-2 bg-white/90 rounded-full">
                                        <svg class="w-5 h-5 text-ink-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <input type="file" name="cover" accept="image/*" x-ref="coverInput" @change="handleFile($event)" class="hidden" id="coverInput">
                    </div>

                    {{-- Tambahan: Input URL Cover --}}
                    <div class="mt-4 pt-4 border-t border-ink-100">
                        <label class="text-xs font-medium text-ink-600 mb-2 block">Atau Gunakan URL Cover</label>
                        <input type="url" name="cover_url" id="coverUrlInput"
                            value="{{ old('cover_url', Str::startsWith($book->cover, ['http://', 'https://']) ? $book->cover : '') }}"
                            class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm"
                            placeholder="https://example.com/cover.jpg"
                            oninput="updatePreviewFromUrl(this.value)">
                        <p class="text-xs text-ink-400 mt-1">Kosongkan jika tidak ingin mengubah cover</p>
                    </div>
                    @if($book->cover_url)
                        <p class="text-xs text-ink-400 text-center mt-2">Klik gambar untuk mengganti</p>
                    @endif

                    {{-- Ebook Section --}}
                    <div class="mt-4 pt-4 border-t border-ink-100">
                        <label class="text-xs font-medium text-ink-600 mb-2 block">File Ebook (PDF)</label>
                        @if($book->ebook_file)
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-xl mb-2">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span class="text-sm text-blue-700 truncate max-w-[150px] block">{{ $book->ebook_file }}</span>

                            </div>
                            <label for="ebookInput" class="text-xs text-blue-600 hover:text-blue-700 cursor-pointer">Ganti</label>
                        </div>
                        @else
                        <label for="ebookInput" class="flex items-center justify-center gap-2 px-4 py-3 border-2 border-dashed border-ink-200 rounded-xl cursor-pointer hover:border-primary-400 hover:bg-primary-50/10 transition-colors">
                            <svg class="w-5 h-5 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span class="text-sm text-ink-500 truncate max-w-[150px] block" id="ebookName">Klik untuk upload PDF</span>
                        </label>
                        @endif
                        <input type="file" name="ebook" accept="application/pdf" id="ebookInput" class="hidden" onchange="handleEbookUpload(this)">
                        <p id="ebookPages" class="text-xs text-primary-600 mt-2 {{ $book->ebook_pages ? '' : 'hidden' }}">

                            <span id="pageCount">{{ $book->ebook_pages ? $book->ebook_pages : '0' }}</span> halaman terdeteksi
                        </p>
                    </div>

                    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
                    <script>
                        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

function handleEbookUpload(input) {
                            const file = input.files[0];
                            if (!file) return;

                            // Cek size sebelum upload (100MB limit misalnya)
                            if (file.size > 30 * 1024 * 1024) {
                                showAlert('File Terlalu Besar', 'Ukuran file PDF melebihi batas maksimal 30MB. Silakan kompres file terlebih dahulu.');
                                input.value = '';
                                return;
                            }

                            const nameEl = document.getElementById('ebookName');
                            const pagesEl = document.getElementById('ebookPages');
                            const countEl = document.getElementById('pageCount');

                            if (nameEl) nameEl.textContent = file.name;
                            if (pagesEl) {
                                pagesEl.classList.remove('hidden');
                                if (countEl) countEl.textContent = '...';
                            }

const reader = new FileReader();
                            reader.onload = function(e) {
                                const typedarray = new Uint8Array(e.target.result);
                                pdfjsLib.getDocument(typedarray).promise.then(function(pdf) {
                                    if (countEl) countEl.textContent = pdf.numPages;

                                    // Also update manual input field
                                    const manualInput = document.querySelector('input[name="ebook_pages"]');
                                    if (manualInput) manualInput.value = pdf.numPages;

                                    let pagesInput = document.getElementById('ebookPagesInput');
                                    if (pagesInput) pagesInput.remove();
                                    pagesInput = document.createElement('input');
                                    pagesInput.type = 'hidden';
                                    pagesInput.name = 'ebook_pages';
                                    pagesInput.id = 'ebookPagesInput';
                                    pagesInput.value = pdf.numPages;
                                    input.parentElement.appendChild(pagesInput);
                                    console.log('Set ebook_pages to:', pdf.numPages);
                                }).catch(function() {
                                    if (countEl) countEl.textContent = '?';
                                });
                            };
                            reader.readAsArrayBuffer(file);
                        }
                    </script>
                </div>
            </div>

            {{-- Right: Details --}}
            <div class="lg:col-span-3 space-y-5">
                {{-- Basic Info --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100">
                    <h3 class="font-semibold text-ink-800 text-sm mb-4 flex items-center gap-2">
                        <span class="w-5 h-5 bg-primary-100 rounded-md flex items-center justify-center text-xs font-bold">1</span>
                        Informasi Dasar
                    </h3>
                    <div class="space-y-4">
                        <x-inputs.text name="title" label="Judul Buku" :required="true" :value="$book->title" placeholder="Masukkan judul buku" />

                        <div class="grid sm:grid-cols-2 gap-4">
                            <x-inputs.text name="isbn" label="ISBN" :value="$book->isbn" placeholder="978-xxx-xxx-xxx" />
                            <x-inputs.select name="language" label="Bahasa">
                                <option value="Indonesia" {{ old('language', $book->language) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                <option value="Inggris" {{ old('language', $book->language) == 'Inggris' ? 'selected' : '' }}>Inggris</option>
                                <option value="Mandarin" {{ old('language', $book->language) == 'Mandarin' ? 'selected' : '' }}>Mandarin</option>
                                <option value="Jepang" {{ old('language', $book->language) == 'Jepang' ? 'selected' : '' }}>Jepang</option>
                                <option value="Arab" {{ old('language', $book->language) == 'Arab' ? 'selected' : '' }}>Arab</option>
                                <option value="Lainnya" {{ old('language', $book->language) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </x-inputs.select>
                        </div>

                        <x-inputs.textarea name="synopsis" label="Sinopsis" :value="$book->synopsis" placeholder="Ringkasan cerita atau isi buku..." />
                    </div>
                </div>

                {{-- Relations --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100">
                    <h3 class="font-semibold text-ink-800 text-sm mb-4 flex items-center gap-2">
                        <span class="w-5 h-5 bg-primary-100 rounded-md flex items-center justify-center text-xs font-bold">2</span>
                        Penulis & Penerbit
                    </h3>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <x-inputs.select name="author_id" label="Penulis">
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                            @endforeach
                        </x-inputs.select>

                        <x-inputs.select name="publisher_id" label="Penerbit">
                            @foreach($publishers as $pub)
                                <option value="{{ $pub->id }}" {{ old('publisher_id', $book->publisher_id) == $pub->id ? 'selected' : '' }}>{{ $pub->name }}</option>
                            @endforeach
                        </x-inputs.select>

                        <x-inputs.select name="category_id" label="Kategori">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </x-inputs.select>
                    </div>
                </div>

                {{-- Publication Details --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100">
                    <h3 class="font-semibold text-ink-800 text-sm mb-4 flex items-center gap-2">
                        <span class="w-5 h-5 bg-primary-100 rounded-md flex items-center justify-center text-xs font-bold">3</span>
                        Detail Penerbitan & Stok
                    </h3>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Tahun Terbit</label>
                            <input type="number" name="publish_year" value="{{ old('publish_year', $book->publish_year) }}" min="1000" max="{{ date('Y')+1 }}"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('publish_year') border-red-400 @enderror">
                            @error('publish_year')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Jumlah Halaman</label>
                            <input type="number" name="total_pages" value="{{ old('total_pages', $book->total_pages) }}" min="1"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('total_pages') border-red-400 @enderror">
                            @error('total_pages')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Halaman Ebook</label>
                            <input type="number" name="ebook_pages" value="{{ old('ebook_pages', $book->ebook_pages) }}" min="1"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm"
                                placeholder="Jumlah halaman PDF">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Edisi</label>
                            <input type="text" name="edition" value="{{ old('edition', $book->edition) }}"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('edition') border-red-400 @enderror"
                                placeholder="1st, 2nd, dll">
                            @error('edition')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Stok Total</label>
                            <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" min="1" required
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('stock') border-red-400 @enderror">
                            @error('stock')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Berat (gram)</label>
                            <input type="number" name="weight" value="{{ old('weight', $book->weight) }}" min="0" step="0.01"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('weight') border-red-400 @enderror">
                            @error('weight')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Lebar (cm)</label>
                            <input type="number" name="width" value="{{ old('width', $book->width) }}" min="0" step="0.1"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('width') border-red-400 @enderror">
                            @error('width')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Panjang (cm)</label>
                            <input type="number" name="length" value="{{ old('length', $book->length) }}" min="0" step="0.1"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('length') border-red-400 @enderror">
                            @error('length')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

<div class="grid sm:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Denda per Hari (Rp)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-ink-400 text-sm">Rp</span>
                                <input type="number" name="late_fee_per_day" value="{{ old('late_fee_per_day', $book->late_fee_per_day) }}" min="0" step="500"
                                    class="w-full pl-8 pr-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Lokasi Rak</label>
                            <input type="text" name="shelf_location" value="{{ old('shelf_location', $book->shelf_location) }}"
                                class="w-full px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm @error('shelf_location') border-red-400 @enderror"
                                placeholder="A-1, B-3, dll">
                            @error('shelf_location')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 mt-4">
                        <x-inputs.select name="risk_level" label="Tingkat Risiko">
                            <option value="low" {{ old('risk_level', $book->risk_level) == 'low' ? 'selected' : '' }}>Rendah (Low)</option>
                            <option value="medium" {{ old('risk_level', $book->risk_level) == 'medium' ? 'selected' : '' }}>Sedang (Medium)</option>
                            <option value="high" {{ old('risk_level', $book->risk_level) == 'high' ? 'selected' : '' }}>Tinggi (High)</option>
                        </x-inputs.select>
                        <div>
                            <label class="block text-xs font-medium text-ink-700 mb-1.5">Harga Ganti (jika hilang)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-ink-400 text-sm">Rp</span>
                                <input type="number" name="replacement_price" value="{{ old('replacement_price', $book->replacement_price) }}" min="0"
                                    class="w-full pl-8 pr-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm"
                                    placeholder="Opsional">
                            </div>
                            <p class="text-xs text-ink-400 mt-1">Kosongkan = otomatis hitung</p>
                        </div>
                    </div>
                </div>

                {{-- Options --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100">
                    <h3 class="font-semibold text-ink-800 text-sm mb-4 flex items-center gap-2">
                        <span class="w-5 h-5 bg-primary-100 rounded-md flex items-center justify-center text-xs font-bold">4</span>
                        Opsi Tambahan
                    </h3>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="is_featured" value="1" {{ $book->is_featured ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-primary-600 focus:ring-primary-400">
                            <div>
                                <span class="text-sm font-medium text-ink-700 group-hover:text-ink-900">Buku Unggulan</span>
                                <p class="text-xs text-ink-400">Tampilkan di halaman utama</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="is_active" value="1" {{ $book->is_active ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-primary-600 focus:ring-primary-400">
                            <div>
                                <span class="text-sm font-medium text-ink-700 group-hover:text-ink-900">Buku Aktif</span>
                                <p class="text-xs text-ink-400">Buku dapat dipinjam oleh anggota</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="flex-1 sm:flex-none sm:px-8 py-3 bg-gradient-to-r from-primary-500 to-primary-700 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-primary-200 transition-all hover:-translate-y-0.5 text-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Perbarui Buku
                    </button>
                    <a href="{{ route('admin.books.index') }}" class="flex-1 sm:flex-none sm:px-8 py-3 border border-ink-300 text-ink-600 font-semibold rounded-xl hover:bg-ink-50 transition-colors text-sm text-center">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function bookForm() {
    return {
        previewUrl: null,
        currentCover: '{{ $book->cover_url }}',

        handleFile(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    return;
                }
                const reader = new FileReader();
                reader.onload = (e) => { this.previewUrl = e.target.result; };
                reader.readAsDataURL(file);
            }
        }
    }
}

window.updatePreviewFromUrl = function(url) {
    const preview = document.getElementById('coverPreview');
    if (url && url.match(/^https?:\/\/.+/)) {
        preview.src = url;
    }
};
</script>
@endsection
