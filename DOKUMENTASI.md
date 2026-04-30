# LibraFlow - Dokumentasi Ringkas

---

## 📝 Catatan

- **Nama**: LibraFlow - Sistem Perpustakaan Digital
- **Framework**: Laravel 13 + PHP 8.3
- **Database**: MySQL (perpustakaanv2)
- **UI**: Blade + TailwindCSS + Alpine.js
- **Bahasa**: Indonesian (views, messages)

### Ketentuan Fitur

1. **User Roles**: `admin` | `user`
2. **Book Risk**: `low` (Umum max 5 buku), `medium` (Terbatas max 2), `high` (Langka max 1 + deposit)
3. **Loan Duration**: Default 7 hari, extend max 3 hari (1x saja)
4. **Denda**: `hari × late_fee_per_hari × risk_multiplier`
5. **Booking**: Expired 1 jam jika tidak diambil
6. **Verifikasi**: Email WAJIB, Phone WAJIB sebelum pinjam
7. **Deposit**: Wajib untuk buku Langka (risk_level = high)

---

## ⚙️ Setup .env

```env
# Application
APP_NAME=LibraFlow
APP_URL=http://localhost:8000
APP_ENV=local
APP_DEBUG=true

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaanv2
DB_USERNAME=root
DB_PASSWORD=

# Session & Queue
SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database

# Mail (optional)
MAIL_MAILER=log

# Twilio SMS (optional)
TWILIO_SID=
TWILIO_TOKEN=
TWILIO_FROM_NUMBER=
```

---

## 🚀 Setup Project

```bash
# 1. Install dependencies
composer install --prefer-dist
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Setup database
# Buat database MySQL: perpustakaanv2
php artisan migrate --force

# 4. Seed data (optional)
php artisan db:seed

# 5. Build frontend
npm run build

# 6. Run server
php artisan serve
```

### Akun Default

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@libraflow.test | password |
| User | user@libraflow.test | password |

---

## 💻 Tech Info

```json
{
    "require": {
        "php": "^8.3",
        "laravel/framework": "^13.0",
        "barryvdh/laravel-dompdf": "^3.1",
        "twilio/sdk": "^8.11"
    }
}
```

- **PHP**: 8.3+
- **Laravel**: 13.x
- **MySQL**: 8.0+
- **Frontend**: TailwindCSS v4, Alpine.js, Chart.js
- **PDF**: barryvdh/laravel-dompdf

### Models

| Model | tabel |
|------|-------|
| User | users |
| Book | books |
| Author | authors |
| Publisher | publishers |
| Category | categories |
| BookLoan | book_loans |
| LoanRequest | loan_requests |
| Booking | bookings |
| Wishlist | wishlists |
| Notification | notifications |

---

## 🌐 Routes Web

### Public

| Method | URL | Controller |
|-------|-----|------------|
| GET | `/` | HomeController@index |
| GET | `/login` | LoginController@show |
| POST | `/login` | LoginController@login |
| GET | `/register` | RegisterController@show |
| POST | `/register` | RegisterController@register |
| GET | `/books` | BookController@index |
| GET | `/books/{slug}` | BookController@show |
| GET | `/books/{slug}/ebook` | BookController@viewEbook |
| GET | `/authors` | AuthorController@publicIndex |
| GET | `/publishers` | PublisherController@publicIndex |
| GET | `/categories` | CategoryController@publicIndex |
| GET | `/categories/{slug}` | CategoryController@publicShow |

### Auth (Login Required)

| Method | URL | Nama Route |
|-------|-----|------------|
| POST | `/logout` | logout |
| GET | `/email/verify` | verification.notice |
| GET | `/email/verify/{id}/{hash}` | verification.verify |
| POST | `/email/resend` | verification.resend |

### User (verified)

| Method | URL | Nama Route |
|-------|-----|------------|
| GET | `/user/dashboard` | user.dashboard |
| GET | `/user/loans` | user.loans |
| GET | `/user/wishlist` | user.wishlist |
| GET | `/user/bookings` | user.bookings |
| GET | `/user/profile` | user.profile |
| GET | `/user/notifications` | user.notifications |
| GET | `/phone-verify` | user.phone-verify |
| POST | `/phone-verify/send` | user.phone-verify.send |
| POST | `/phone-verify/verify` | user.phone-verify.verify |
| POST | `/books/{book}/wishlist` | user.wishlist.add |
| DELETE | `/wishlist/{wishlist}` | user.wishlist.remove |
| POST | `/books/{book}/request` | user.request-loan |
| DELETE | `/books/{book}/request` | user.loan-requests.cancel |
| POST | `/books/{book}/book` | user.book-loan |
| PUT | `/loans/{loan}/bookmark` | user.loan.bookmark |
| PUT | `/loans/{loan}/extend` | user.loan.extend |
| POST | `/loans/{loan}/pay-deposit` | user.loan.pay-deposit |
| POST | `/bookings/{booking}/cancel` | user.booking.cancel |
| PUT | `/profile` | user.profile.update |
| GET | `/books/{slug}/ebook` | books.ebook |

### Admin

| Method | URL | Nama Route |
|-------|-----|------------|
| GET | `/admin/dashboard` | admin.dashboard |
| GET | `/admin/books` | admin.books.index |
| POST | `/admin/books` | admin.books.store |
| GET | `/admin/books/create` | admin.books.create |
| GET | `/admin/books/{book}/edit` | admin.books.edit |
| PUT | `/admin/books/{book}` | admin.books.update |
| DELETE | `/admin/books/{book}` | admin.books.destroy |
| GET | `/admin/authors` | admin.authors.index |
| POST | `/admin/authors` | admin.authors.store |
| GET | `/admin/publishers` | admin.publishers.index |
| POST | `/admin/publishers` | admin.publishers.store |
| GET | `/admin/categories` | admin.categories.index |
| POST | `/admin/categories` | admin.categories.store |
| GET | `/admin/loans` | admin.loans.index |
| GET | `/admin/bookings` | admin.bookings |
| POST | `/admin/bookings/{booking}/cancel` | admin.bookings.cancel |
| GET | `/admin/fines` | admin.loans.fines |
| POST | `/admin/loans/{loan}/return` | admin.loans.return |
| POST | `/admin/loans/{loan}/pay-fine` | admin.loans.pay-fine |
| GET | `/admin/loan-requests` | admin.loan-requests |
| POST | `/admin/loan-requests/{req}/approve` | admin.loan-requests.approve |
| POST | `/admin/loan-requests/{req}/reject` | admin.loan-requests.reject |
| GET | `/admin/users` | admin.users.index |
| GET | `/admin/users/{user}/stats` | admin.users.stats |
| GET | `/admin/reports/loans` | admin.reports.loans |
| GET | `/admin/reports/books` | admin.reports.books |
| GET | `/admin/reports/fines` | admin.reports.fines |
| GET | `/admin/reports/users` | admin.reports.users |
| GET | `/admin/api/chart-data` | admin.api.chart |
| GET | `/admin/api/expire-bookings` | - |

---

## 📋 Peraturan Fitur

### 1. Peminjaman

- User HARUS sudah verifikasi email DAN phone
- Request via form "Ajukan Peminjaman"
- Admin approve/reject
- Approved → ambil buku dalam 24 jam
- Loan aktif dengan due_date = loan_date + 7 hari

### 2. Pengembalian

- User kembalikan ke perpustakaan
- Admin proses "Kembali"
- Sistem hitung denda jika overdue
- Denda = hari × late_fee × risk_multiplier

### 3. Perpanjangan

- Klik "Perpanjangan" di peminjaman aktif
- Maks 3 hari, hanya 1x dalam seminggu
- Reset lagi seminggu setelah melakukan perpanjangan
- Tidak bisa jika ada antrian (booking waiting)

### 4. Booking (Antrian)

- Aktif otomatis saat stok = 0
- Prioritas FIFO
- Notifikasi ke user saat stok tersedia
- expired 1 jam jika tidak diambil

### 5. Wishlist

- Klik icon hati di detail buku
- Bisa add/remove kapan saja

### 6. Bookmark Progress

- Update halaman saat ini di "Peminjaman Saya"
- Simpan progress baca

### 7. Laporan

- Admin: menu Laporan
- 4 jenis: Peminjaman, Buku, Denda, User
- Format: PDF
- Filter: tanggal

### 8. Deposit Buku Langka

- Otomatis aktif untuk risk_level = high
- User wajib upload bukti transfer
- Admin verifikasi kode deposit
- Refund saat buku dikembalikan + tidak rusak

### 9. Phone Verification

- OTP 6 digit via Twilio SMS
- Atau simulation mode jika TWILIO_SID kosong
- Temporary phone diblok (prefix tertentu)
- **WAJIB hanya untuk buku Langka** (risk_level = high)

### 10. Risk Level Buku

| Level | Max Pinjam | Denda | Deposit | Ebook |
|-------|-------------|-------|---------|-------|
| low | 5 | 1x | ❌ | ✅ |
| medium | 2 | 2x | ❌ | ✅ |
| high | 1 | 3x | ✅ | ✅ |

### 11. Ebook

- File disimpan di `storage/app/ebooks/` (private, tidak bisa akses langsung via URL)
- Upload via Admin: form tambah/edit buku (field ebook)
- Format: PDF, max 50MB
- Akses: Login required, tidak perlu pinjam buku
- Auto-hitung jumlah halaman saat upload
- Display via PDF reader di browser

---

*Dokumen update: April 2026*