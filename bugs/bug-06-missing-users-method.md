# Bug #6: Missing `users` Method in AdminController

## Severity: HIGH

## Location
- File: `app/Http/Controllers/AdminController.php`
- Route: `routes/web.php` line 49

## Description
Terdapat route `admin.users.index` yang memanggil method `users` di `AdminController`, tetapi method tersebut tidak ada di controller.

## Route Definition (web.php:49)
```php
Route::get('/users', [AdminController::class, 'users'])->name('users.index');
```

## Error
```
BadMethodCallException: Method App\Http\Controllers\AdminController::users does not exist.
```

## Suggested Fix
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
