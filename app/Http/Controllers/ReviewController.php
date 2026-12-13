<?php
 
namespace App\Http\Controllers;
 
use App\Models\Booking;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
 
class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking, Product $product)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
 
        if ($booking->status !== 'dikembalikan') {
            return back()->with('error',
                'Ulasan hanya dapat dibuat setelah barang dikembalikan.');
        }
 
        if (!$booking->products()->where('products.id', $product->id)->exists()) {
            return back()->with('error', 'Barang ini tidak ada pada sewa tersebut.');
        }
 
        if ($booking->reviews()->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Kamu sudah mengulas barang ini.');
        }
 
        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);
 
        Review::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'booking_id' => $booking->id,
            'rating'     => $data['rating'],
            'comment'    => $data['comment'] ?? null,
        ]);
 
        return back()->with('success', 'Terima kasih, ulasanmu tersimpan.');
    }
}
