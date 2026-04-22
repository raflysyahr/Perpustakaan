# Bug Report - Perpustakaan (Library Management System)

Tanggal: 17 April 2026
Total Bug: 16

---

## Daftar Bug

| # | Severity | Judul | File | Status |
|---|----------|-------|------|--------|
| 1 | HIGH | Vue-like Blade syntax error di loans/index | `admin/loans/index.blade.php:78` | AKTIF |
| 2 | MEDIUM | Vue-like Blade syntax error di users/stats | `admin/users/stats.blade.php:23` | AKTIF |
| 3 | HIGH | Wrong model di adminRequests - query BookLoan bukan LoanRequest | `LoanController.php:131-145` | AKTIF |
| 4 | MEDIUM | Null color error di home.blade.php | `home.blade.php:114` | AKTIF |
| 5 | HIGH | Missing users() method di AdminController | `AdminController.php` | AKTIF |
| 6 | MEDIUM | Missing create view untuk Author | `AuthorController.php` | AKTIF |
| 7 | MEDIUM | Missing create view untuk Publisher | `PublisherController.php` | AKTIF |
| 8 | MEDIUM | Missing create view untuk Category | `CategoryController.php` | AKTIF |
| 9 | HIGH | Slug tidak di-update saat title buku diubah | `BookController.php:88-104` | AKTIF |
| 10 | MEDIUM | Query langsung di view (bad practice) | `admin/books/index.blade.php:42` | AKTIF |
| 11 | MEDIUM | Query langsung di view tanpa pagination links | `admin/users/index.blade.php:25` | AKTIF |
| 12 | MEDIUM | author/create.blade.php dan edit.blade.php tidak ada | `AuthorController.php` | AKTIF |
| 13 | MEDIUM | publisher/create.blade.php dan edit.blade.php tidak ada | `PublisherController.php` | AKTIF |
| 14 | MEDIUM | category/create.blade.php dan edit.blade.php tidak ada | `CategoryController.php` | AKTIF |
| 15 | LOW | Placeholder image URL invalid di beberapa tempat | Various views | AKTIF |
| 16 | LOW | Trailing whitespace di migration files | `database/migrations/*.php` | AKTIF |

---

## Bug Detail

### BUG #1: Vue-like Blade Syntax Error di loans/index
**Severity:** HIGH
**File:** `resources/views/admin/loans/index.blade.php:78`

**Deskripsi:**
Menggunakan sintaks Vue `@{{ }}` bukan Blade `{{ }}` untuk menampilkan username, sehingga username tidak akan dirender.

**Kode Bermasalah:**
```blade
<p class="text-xs text-ink-400">{{ '@{{ $loan->user->username }}' }}</p>
```

**Fix:**
```blade
<p class="text-xs text-ink-400">{{ $loan->user->username }}</p>
```

---

### BUG #2: Vue-like Blade Syntax Error di users/stats
**Severity:** MEDIUM
**File:** `resources/views/admin/users/stats.blade.php:23`

**Deskripsi:**
Sama seperti bug #1, menggunakan sintaks Vue untuk username.

**Kode Bermasalah:**
```blade
<p class="text-ink-500 text-sm">@{{ $user->username }} · {{ $user->email }}</p>
```

**Fix:**
```blade
<p class="text-ink-500 text-sm">{{ '@' . $user->username }} · {{ $user->email }}</p>
```

---

### BUG #3: Wrong Model di adminRequests
**Severity:** HIGH
**File:** `app/Http/Controllers/LoanController.php:131-145`

**Deskripsi:**
Method `adminRequests` query `BookLoan` (tabel peminjaman aktual) padahal seharusnya query `LoanRequest` (tabel permintaan peminjaman).

**Kode Bermasalah:**
```php
public function adminRequests(Request $request)
{
    $query = BookLoan::with(['user', 'book.author'])->latest();  // BUG: Should be LoanRequest

    if ($request->status) $query->where('status', $request->status);
    if ($request->user_id) $query->where('user_id', $request->user_id);
    if ($request->overdue) $query->where('status', 'overdue');  // LoanRequest doesn't have 'overdue' status
}
```

**Fix:**
```php
public function adminRequests(Request $request)
{
    $query = LoanRequest::with(['user', 'book.author'])->latest();

    if ($request->status) $query->where('status', $request->status);
    if ($request->user_id) $query->where('user_id', $request->user_id);
    // Remove overdue filter since LoanRequest only has 'pending', 'approved', 'rejected'
}
```

---

### BUG #4: Null Color Error di home.blade.php
**Severity:** MEDIUM
**File:** `resources/views/home.blade.php:114`

**Deskripsi:**
Menggunakan `ltrim($book->category->color, '#')` untuk placeholder image, tetapi jika `category->color` null, URL placeholder akan invalid.

**Kode Bermasalah:**
```blade
onerror="this.src='https://placehold.jp/{{ ltrim($book->category->color, '#') }}/fff/200x300.png?text=📚'"
```

**Fix:**
```blade
onerror="this.src='https://placehold.jp/{{ ltrim($book->category->color ?? '#e07710', '#') }}/fff/200x300.png?text=📚'"
```

---

### BUG #5: Missing users() Method di AdminController
**Severity:** HIGH
**File:** `app/Http/Controllers/AdminController.php`

**Deskripsi:**
Terdapat route `admin.users.index` yang memanggil method `users` di `AdminController`, tetapi method tersebut tidak ada di controller.

**Route (web.php:50):**
```php
Route::get('/users', [AdminController::class, 'users'])->name('users.index');
```

**Fix:**
Tambahkan method `users` ke `AdminController.php`:
```php
public function users(Request $request)
{
    $query = User::query()->where('role', 'user');

    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%")
              ->orWhere('email', 'like', "%{$request->search}%");
        });
    }

    $users = $query->withCount(['loans', 'activeLoans', 'overdueLoans'])
                   ->latest()
                   ->paginate(20);

    return view('admin.users.index', compact('users'));
}
```

---

### BUG #6-8: Missing Create Views (Author, Publisher, Category)
**Severity:** MEDIUM
**File:**
- `app/Http/Controllers/AuthorController.php:15-17`
- `app/Http/Controllers/PublisherController.php:15-17`
- `app/Http/Controllers/CategoryController.php:16-18`

**Deskripsi:**
Controller memiliki method `create()` yang me-return view `admin.authors.create`, `admin.publishers.create`, dan `admin.categories.create`, tetapi file-file view tersebut tidak ada.

**Fix:**
Buat file view berikut:
- `resources/views/admin/authors/create.blade.php`
- `resources/views/admin/authors/edit.blade.php`
- `resources/views/admin/publishers/create.blade.php`
- `resources/views/admin/publishers/edit.blade.php`
- `resources/views/admin/categories/create.blade.php`
- `resources/views/admin/categories/edit.blade.php`

---

### BUG #9: Slug Tidak Di-update Saat Title Berubah
**Severity:** HIGH
**File:** `app/Http/Controllers/BookController.php:88-104`

**Deskripsi:**
Method `update` tidak memperbarui slug saat title buku diubah, sehingga URL buku akan broken jika title berubah.

**Kode Bermasalah:**
```php
public function update(Request $request, Book $book)
{
    $request->validate([
        'title' => 'required|max:255',
        'stock' => 'required|integer|min:1',
        'cover' => 'nullable|image|max:2048',
    ]);

    $data = $request->except(['cover', '_token', '_method']);
    // BUG: tidak mengupdate slug saat title berubah
}
```

**Fix:**
```php
public function update(Request $request, Book $book)
{
    $request->validate([
        'title' => 'required|max:255',
        'stock' => 'required|integer|min:1',
        'cover' => 'nullable|image|max:2048',
    ]);

    $data = $request->except(['cover', '_token', '_method']);

    if ($request->title !== $book->title) {
        $data['slug'] = Str::slug($request->title) . '-' . time();
    }
}
```

---

### BUG #10-11: Query Langsung di View (Bad Practice)
**Severity:** MEDIUM
**Files:**
- `resources/views/admin/books/index.blade.php:42`
- `resources/views/admin/users/index.blade.php:25`

**Deskripsi:**
View melakukan query database langsung menggunakan Model, bukan menerima data dari controller. Ini melanggar MVC pattern dan membuat kode sulit di-maintain.

**Kode Bermasalah (books/index):**
```blade
@forelse(\App\Models\Book::with(['author','category'])->when(request('search'), fn($q) => $q->where('title','like','%'.request('search').'%'))->paginate(20) as $book)
```

**Kode Bermasalah (users/index):**
```blade
@foreach(\App\Models\User::where('role','user')->when(request('search'), fn($q) => $q->where('name','like','%'.request('search').'%')->orWhere('email','like','%'.request('search').'%'))->withCount(['loans','activeLoans','overdueLoans'])->paginate(12) as $user)
```

**Fix:**
Pindahkan logic ke controller dan pass data dari controller ke view.

---

### BUG #12-14: View Files untuk CRUD Author/Publisher/Category Tidak Ada
**Severity:** MEDIUM

**Deskripsi:**
Berikut file yang perlu dibuat:
- `resources/views/admin/authors/create.blade.php`
- `resources/views/admin/authors/edit.blade.php`
- `resources/views/admin/publishers/create.blade.php`
- `resources/views/admin/publishers/edit.blade.php`
- `resources/views/admin/categories/create.blade.php`
- `resources/views/admin/categories/edit.blade.php`

---

### BUG #15: Placeholder Image URL Invalid
**Severity:** LOW
**Files:** Various views

**Deskripsi:**
Beberapa placeholder image menggunakan format URL yang salah atau tidak handle case null color.

**Lokasi:**
- `home.blade.php:60,114`
- `books/index.blade.php:107`
- `books/show.blade.php:18,107`
- `admin/books/index.blade.php:47`
- `admin/books/create.blade.php`
- `admin/books/edit.blade.php:27`
- `admin/loans/requests.blade.php:28`

**Fix:**
Pastikan semua placeholder menggunakan fallback yang valid dengan default color.

---

### BUG #16: Trailing Whitespace di Migration Files
**Severity:** LOW
**Files:** `database/migrations/2026_04_16_091817_create_book_loans_table.php`

**Deskripsi:**
File migration memiliki banyak baris kosong (trailing whitespace) di akhir file.

**Fix:**
Hapus baris kosong多余 di akhir file.

---

## Ringkasan Prioritas Fix

### Priority 1 (Segera Fix):
1. **BUG #5** - Missing users() method - Memblokir halaman daftar user
2. **BUG #3** - Wrong model di adminRequests - Data salah ditampilkan
3. **BUG #9** - Slug tidak update - URL broken

### Priority 2 (Harus Fix):
4. **BUG #1** - Vue syntax error - Username tidak tampil
5. **BUG #2** - Vue syntax error - Username tidak tampil
6. **BUG #6-8, #12-14** - Missing views - Error 500 saat akses

### Priority 3 (Should Fix):
7. **BUG #4** - Null color error
8. **BUG #10-11** - Bad practice (query di view)

### Priority 4 (Nice to Fix):
9. **BUG #15** - Placeholder URL
10. **BUG #16** - Trailing whitespace
