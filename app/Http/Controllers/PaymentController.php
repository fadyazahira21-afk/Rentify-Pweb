<?php
 
namespace App\Http\Controllers;
 
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
 
class PaymentController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        // Hanya pemilik sewa yang boleh membayar.
        abort_unless($booking->user_id === auth()->id(), 403);
 
        if ($booking->status !== 'menunggu') {
            return back()->with('error',
                'Pembayaran hanya dapat dikirim untuk sewa berstatus menunggu.');
        }
 
        $sudahAda = $booking->payments()
            ->whereIn('status', ['menunggu', 'terverifikasi'])
            ->exists();
 
        if ($sudahAda) {
            return back()->with('error', 'Pembayaran untuk sewa ini sudah dikirim.');
        }
 
        $data = $request->validate([
            'method'    => ['required', 'in:transfer,e-wallet,tunai'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);
 
        Payment::create([
            'booking_id' => $booking->id,
            'amount'     => $booking->total_price,
            'method'     => $data['method'],
            'reference'  => $data['reference'] ?? null,
            'status'     => 'menunggu',
        ]);
 
        return back()->with('success',
            'Pembayaran terkirim dan menunggu verifikasi admin.');
    }
}
