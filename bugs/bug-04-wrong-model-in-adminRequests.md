# Bug #4: Wrong Model Queried in `adminRequests` Method

## Severity: HIGH

## Location
- File: `app/Http/Controllers/LoanController.php`
- Line: 64-78

## Description
Method `adminRequests` query `BookLoan` (tabel peminjaman aktual) padahal seharusnya query `LoanRequest` (tabel permintaan peminjaman).

## Current Code (lines 66-72)
```php
public function adminRequests(Request $request)
{
    $query = BookLoan::with(['user', 'book.author'])->latest();  // BUG: Should be LoanRequest

    if ($request->status) $query->where('status', $request->status);
    if ($request->user_id) $query->where('user_id', $request->user_id);
    if ($request->overdue) $query->where('status', 'overdue');
    // ...
}
```

## Impact
Halaman "Permintaan Peminjaman" (`admin.loan-requests`) tidak menampilkan data yang benar karena salah query model.

## Suggested Fix
```php
public function adminRequests(Request $request)
{
    $query = LoanRequest::with(['user', 'book.author'])->latest();

    if ($request->status) $query->where('status', $request->status);
    if ($request->user_id) $query->where('user_id', $request->user_id);
    // Remove overdue filter since LoanRequest only has 'pending', 'approved', 'rejected'
}
```
