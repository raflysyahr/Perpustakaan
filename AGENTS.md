# Perpustakaan (Library Management System)

Laravel 13 library management app in Indonesian (Bahasa Indonesia).

## Key Commands

```bash
# Setup (install + migrate + build)
composer setup

# Dev server (runs server, queue, logs, vite concurrently)
composer dev

# Tests (uses SQLite in-memory)
composer test

# Single test
php artisan test --filter=TestName
```

## Tech Stack

- Laravel 13 + PHP 8.3
- MySQL (`perpustakaanv2` database)
- Tailwind CSS v4 + Vite
- barryvdh/laravel-dompdf (PDF generation)
- Queue/Cache: database driver

## Architecture

- **Models**: User, Book, Author, Publisher, Category, BookLoan, LoanRequest, Notification
- **Admin check**: `User::isAdmin()` (role === 'admin') via `AdminMiddleware`
- **Routes**: web.php (no API routes)
- **UI Language**: Indonesian (views, flash messages, notifications)

## Test Configuration

Tests override DB to SQLite in-memory. Config in `phpunit.xml`:
- `DB_CONNECTION=sqlite`
- `DB_DATABASE=:memory:`
- Queue: sync, Cache: array, Session: array

## Seeding Order

DatabaseSeeder calls: UserSeeder, CategorySeeder, PublisherSeeder, AuthorSeeder, BookSeeder

## Field Conventions

- Books use `slug` for URLs (not ID): `/books/{book:slug}`
- User `role` field: 'admin' | 'user'
- BookLoan `status`: pending, active, overdue, returned
- Default loan duration: 7 days
- Late fee: `late_fee_per_day` on Book model (default 1000)

## Blade Syntax Warning

**Jangan gunakan `@{{ }}` untuk menampilkan username/variabel!** Sintaks ini adalah Vue, bukan Blade.

- **Salah:** `@{{ $user->username }}` → akan menampilkan literal string
- **Benar:** `{{ '@' . $user->username }}` → akan menampilkan `@username`

Selalu gunakan `{{ }}` untuk Blade dan gunakan string concatenation untuk tanda `@`.
