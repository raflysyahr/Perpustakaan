<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'user_id',
        'order_id',
        'snap_token',
        'type',
        'amount',
        'status',
        'expired_at',
        'description',
        'qr_code',
        'qr_string',
        'va_number',
        'va_bank',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Cek apakah sudah diproses
    public function isProcessed(): bool
    {
        return $this->status === 'success';
    }
}
