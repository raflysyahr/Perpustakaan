<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\AssetHelper;

class Publisher extends Model
{
    protected $fillable = ['name', 'city', 'website'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function getLogoUrlAttribute(): string
    {
        return AssetHelper::image($this->logo ?? null, 'images/default-publisher.png');
    }
}