# Bug #2: Vue-like Blade Syntax Error

## Severity: MEDIUM

## Location
- File: `resources/views/admin/loans/index.blade.php`
- Line: 78

## Description
Menggunakan sintaks Vue `@{{ }}` bukan Blade `{{ }}` untuk menampilkan username, sehingga username tidak akan dirender dengan benar.

## Current Code (line 78)
```blade
<p class="text-xs text-ink-400">@{{ $loan->user->username }}</p>
```

## Error
String literal "@{{ $loan->user->username }}" akan ditampilkan apa adanya, tidak rendering username.

## Suggested Fix
```blade
<p class="text-xs text-ink-400">{{ $loan->user->username }}</p>
```
