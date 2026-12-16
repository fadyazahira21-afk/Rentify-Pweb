<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
 
class Booking extends Model
{
    protected $fillable = [
        'booking_code', 'user_id', 'start_date', 'end_date',
        'total_days', 'total_price', 'status', 'note', 'return_requested_at',
    ];
 
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'return_requested_at' => 'datetime',
    ];
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'booking_details')
            ->withPivot(['quantity', 'price_per_day', 'subtotal'])
            ->withTimestamps();
    }
 
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
 
    public function bookingReturn(): HasOne
    {
        return $this->hasOne(BookingReturn::class);
    }
 
    public function penalties(): HasMany
    {
        return $this->hasMany(Penalty::class);
    }
 
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
 
    // Sudah ada pembayaran yang diverifikasi admin?
    public function hasVerifiedPayment(): bool
    {
        return $this->payments()->where('status', 'terverifikasi')->exists();
    }
 
    // Penyewa sudah mengajukan pengembalian, tapi admin belum mengecek barangnya.
    public function awaitingReturnCheck(): bool
    {
        return $this->status === 'disewa' && $this->return_requested_at !== null;
    }

    public function statusLabel(): string
    {
        return $this->awaitingReturnCheck() ? 'Menunggu pengecekan' : ucfirst($this->status);
    }

    // Warna label status untuk tampilan.
    public function badgeClass(): string
    {
        if ($this->awaitingReturnCheck()) {
            return 'bg-orange-100 text-orange-800';
        }

        return match ($this->status) {
            'menunggu'     => 'bg-amber-100 text-amber-800',
            'disewa'       => 'bg-blue-100 text-blue-800',
            'dikembalikan' => 'bg-green-100 text-green-800',
            'ditolak'      => 'bg-red-100 text-red-800',
            default        => 'bg-slate-100 text-slate-700',
        };
    }
}
