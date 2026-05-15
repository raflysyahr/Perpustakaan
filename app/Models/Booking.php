<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Booking extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'book_id', 'status', 'expires_at', 'activated_at'];

    protected $casts = [
        'expires_at' => 'datetime',
        'activated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isExpired()
    {
        return $this->status === 'active' && $this->expires_at && $this->expires_at->isPast();
    }

    public function isActive()
    {
        return $this->status === 'active' && !$this->isExpired();
    }

    public function isWaiting()
    {
        return $this->status === 'waiting';
    }

    public static function activateNextInQueue($bookId, $availableStock)
    {
        return DB::transaction(function () use ($bookId, $availableStock) {
            // Get waiting bookings for this book in FIFO order
            $waitingBookings = self::where('book_id', $bookId)
                ->where('status', 'waiting')
                ->orderBy('created_at')
                ->limit($availableStock)
                ->get();

            $activated = [];

            foreach ($waitingBookings as $booking) {
                $booking->update([
                    'status' => 'active',
                    'activated_at' => now(),
                    'expires_at' => now()->addHours(1), // 1 hour to borrow
                ]);

                // Send notification
                Notification::create([
                    'user_id' => $booking->user_id,
                    'title' => 'Booking Aktif!',
                    'message' => "Buku \"{$booking->book->title}\" tersedia! Anda memiliki 1 jam untuk mengajukan peminjaman.",
                    'type' => 'warning',
                    'icon' => 'clock',
                    'action_url' => route('user.bookings'),
                ]);

                $activated[] = $booking->user_id;
            }

            return $activated;
        });
    }

    public static function getActiveBookingsCount($bookId)
    {
        self::expireOldActiveBookings();
        return self::where('book_id', $bookId)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->count();
    }

    public static function hasActiveBooking($userId, $bookId)
    {
        self::expireOldActiveBookings();
        return self::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    public static function expireOldActiveBookings()
    {
        $expired = self::where('status', 'active')
            ->where('expires_at', '<=', now())
            ->get();






        foreach ($expired as $booking) {
            $booking->update(['status' => 'expired']);

            // Notify user
            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Kadaluarsa',
                'message' => "Booking untuk buku \"{$booking->book->title}\" telah kadaluarsa karena tidak digunakan dalam 1 jam.",
                'type' => 'error',
                'icon' => 'clock',
                'action_url' => route('books.index'),
            ]);

            // Check if there are more waiting bookings and stock available
            $stock = $booking->book->available_stock;
            if ($stock > 0) {
                self::activateNextInQueue($booking->book_id, 1);
            }
        }

        return $expired->count();
    }

    public static function canUserBorrow($userId, $bookId, $book)
    {
        $availableStock = $book->available_stock;

        // If user has active booking for this book, they can borrow
        if (self::hasActiveBooking($userId, $bookId)) {
            return true;
        }

        // Bersihkan booking expired agar perhitungan akurat
        self::expireOldActiveBookings();

        $activeBookings = self::getActiveBookingsCount($bookId);

        // Ada active booking oleh orang lain → tidak boleh bypass queue
        if ($activeBookings > 0) {
            return false;
        }

        // Ada antrian waiting → tidak boleh pinjam langsung
        // (promosi queue dilakukan di requestLoan())
        $hasWaiting = self::where('book_id', $bookId)
            ->where('status', 'waiting')
            ->exists();

        if ($hasWaiting) {
            return false;
        }

        // Tidak ada booking sama sekali → cek stok
        return $availableStock > 0;
    }
}
