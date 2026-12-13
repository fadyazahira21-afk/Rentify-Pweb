<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class Penalty extends Model
{
    protected $fillable = ['booking_id', 'return_id', 'type', 'amount', 'description'];
 
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
 
    public function bookingReturn(): BelongsTo
    {
        return $this->belongsTo(BookingReturn::class, 'return_id');
    }
}
