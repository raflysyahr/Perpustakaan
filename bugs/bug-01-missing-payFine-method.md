# Bug #1: Missing `payFine` Method in LoanController

## Severity: HIGH

## Location
- File: `app/Http/Controllers/LoanController.php`
- Route: `routes/web.php` line 59

## Description
Terdapat route `admin.loans.pay-fine` yang memanggil method `payFine` di `LoanController`, tetapi method tersebut tidak ada di controller.

## Route Definition (web.php:59)
```php
Route::post('/loans/{loan}/pay-fine', [LoanController::class, 'payFine'])->name('loans.pay-fine');
```

## Error
```
BadMethodCallException: Method App\Http\Controllers\LoanController::payFine does not exist.
```

## Suggested Fix
Tambahkan method `payFine` ke `LoanController.php`:

```php
public function payFine(BookLoan $loan)
{
    if ($loan->fine_amount > 0 && !$loan->fine_paid) {
        $loan->update(['fine_paid' => true]);
        return back()->with('success', 'Denda berhasil ditandai lunas!');
    }
    return back()->with('error', 'Tidak ada denda yang perlu dilunasi.');
}
```
