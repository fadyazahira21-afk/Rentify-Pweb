<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class BookingReturn extends Model
{
    // "Return" adalah kata yang dicadangkan PHP, jadi nama class dibuat BookingReturn
    // dan nama tabelnya ditentukan manual.
    protected $table = 'returns';
 
    protected $fillable = [
        'booking_id', 'returned_at', 'late_days', 'item_condition', 'note',
    ];
 
    protected $casts = ['returned_at' => 'date'];
 
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
 
    public function penalties(): HasMany
    {
        return $this->hasMany(Penalty::class, 'return_id');
    }
}
