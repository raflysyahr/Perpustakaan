# Bug #5: Potential Null Color Error in Home Blade

## Severity: MEDIUM

## Location
- File: `resources/views/home.blade.php`
- Line: 114

## Description
Menggunakan `ltrim($book->category->color, '#')` untuk placeholder image, tetapi jika `category->color` null atau tidak ada, ini akan menyebabkan error.

## Current Code (line 114)
```blade
onerror="this.src='https://placehold.jp/{{ ltrim($book->category->color, '#') }}/fff/200x300.png?text=📚'">
```

## Impact
Jika `$book->category->color` null, URL placeholder akan menjadi invalid.

## Suggested Fix
```blade
onerror="this.src='https://placehold.jp/{{ ltrim($book->category->color ?? '#e07710', '#') }}/fff/200x300.png?text=📚'">
```

Atau gunakan default value:
```blade
@php
    $bgColor = ltrim($book->category->color ?? '#e07710', '#');
@endphp
onerror="this.src='https://placehold.jp/{{ $bgColor }}/fff/200x300.png?text=📚'">
```
