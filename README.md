# LibraFlow

Web aplikasi perpustakaan berbasis Laravel 13.

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed
npm install && npm run build
php artisan serve
```

## Akun Default

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@libraflow.test | password |
| User | user@libraflow.test | password |

## Tech Stack

- Laravel 13 + PHP 8.3
- MySQL
- TailwindCSS + Alpine.js

## Dokumentasi Lengkap

Lihat file `DOKUMENTASI.md`