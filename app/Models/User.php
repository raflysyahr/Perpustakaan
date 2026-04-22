<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'name', 'email', 'password', 'role', 'avatar', 'phone', 'address', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime'];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function loans()
    {
        return $this->hasMany(BookLoan::class);
    }

    public function activeLoans()
    {
        return $this->hasMany(BookLoan::class)->whereIn('status', ['active', 'overdue']);
    }

    public function overdueLoans()
    {
        return $this->hasMany(BookLoan::class)->where('status', 'overdue');
    }

    public function totalFines()
    {
        return $this->loans()->where('fine_paid', false)->sum('fine_amount');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', false);
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification());
    }
}