<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LoanRequest extends Model
{
    protected $fillable = ['user_id', 'book_id', 'status', 'reason', 'admin_note'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}