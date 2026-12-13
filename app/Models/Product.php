<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'image',
        'stock', 'price_per_day', 'is_active',
    ];
 
    protected $casts = ['is_active' => 'boolean'];
 
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
 
    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_details')
            ->withPivot(['quantity', 'price_per_day', 'subtotal'])
            ->withTimestamps();
    }
 
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
