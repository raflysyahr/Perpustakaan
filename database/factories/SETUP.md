# Tambahkan HasFactory ke Setiap Model

Buka masing-masing model dan tambahkan trait `HasFactory`.
Contoh untuk `Book.php`:

```php
use Illuminate\Database\Eloquent\Factories\HasFactory; // tambah ini

class Book extends Model
{
    use HasFactory; // tambah ini
    // ...
}
```

## Model yang perlu ditambahkan HasFactory:
- App\Models\User        ← sudah ada (pakai HasFactory dari Authenticatable)
- App\Models\Book
- App\Models\Author
- App\Models\Publisher
- App\Models\Category
- App\Models\BookLoan
- App\Models\LoanRequest
- App\Models\Booking
- App\Models\Review
- App\Models\Wishlist
- App\Models\Notification
