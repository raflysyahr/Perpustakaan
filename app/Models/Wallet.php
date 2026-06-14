<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'user_id',
        'balance',
        'locked_balance',
    ];

    protected $casts = [
        'balance'        => 'decimal:2',
        'locked_balance' => 'decimal:2',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Cek saldo tersedia cukup
    public function isBalanceSufficient($amount): bool
    {
        return $this->balance >= $amount;
    }

    // Tambah saldo
    public function addBalance($amount): void
    {
        $this->increment('balance', $amount);
    }

    // Kunci saldo (saat pinjam buku / withdraw)
    public function lockBalance($amount): void
    {
        if (!$this->isBalanceSufficient($amount)) {
            throw new \RuntimeException('Saldo tidak mencukupi untuk transaksi ini.');
        }
        $this->decrement('balance', $amount);
        $this->increment('locked_balance', $amount);
    }

    // Kembalikan saldo (saat return buku)
    public function unlockBalance($amount): void
    {
        $this->decrement('locked_balance', $amount);
        $this->increment('balance', $amount);
    }

    // Potong denda dari locked_balance, kembalikan sisa deposit
    public function deductFine($depositAmount, $fineAmount): void
    {
        $refund = max(0, $depositAmount - $fineAmount);
        $this->decrement('locked_balance', $depositAmount);
        $this->increment('balance', $refund);
    }
}
