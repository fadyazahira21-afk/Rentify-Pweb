<?php
 
namespace App\Http\Controllers;
 
use App\Models\Booking;
use App\Models\BookingReturn;
use App\Models\Payment;
use App\Models\Penalty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class ManageBookingController extends Controller
{
    private const DENDA_PER_HARI = 25000;
 
    public function index(Request $request)
    {
        $this->authorizeAdmin();
 
        $query = Booking::with(['user', 'products'])->latest();
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        $bookings = $query->paginate(10)->withQueryString();
 
        return view('admin.bookings.index', compact('bookings'));
    }
 
    /* ---------- pembayaran ---------- */
 
    public function verifyPayment(Payment $payment)
    {
        $this->authorizeAdmin();
 
        if ($payment->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }
 
        $payment->update(['status' => 'terverifikasi']);
 
        return back()->with('success', 'Pembayaran diverifikasi.');
    }
 
    public function rejectPayment(Payment $payment)
    {
        $this->authorizeAdmin();
 
        if ($payment->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }
 
        $payment->update(['status' => 'ditolak']);
 
        return back()->with('success',
            'Pembayaran ditolak. Customer dapat mengirim ulang.');
    }
 
    /* ---------- status sewa ---------- */
 
    public function approve(Booking $booking)
    {
        $this->authorizeAdmin();
 
        if ($booking->status !== 'menunggu') {
            return back()->with('error',
                'Hanya sewa berstatus menunggu yang dapat disetujui.');
        }
 
        if (!$booking->hasVerifiedPayment()) {
            return back()->with('error',
                'Pembayaran belum diverifikasi. Verifikasi pembayaran lebih dulu.');
        }
 
        $booking->load('products');
 
        foreach ($booking->products as $product) {
            if ($product->pivot->quantity > $product->stock) {
                return back()->with('error',
                    'Stok ' . $product->name . ' tidak cukup untuk menyetujui sewa ini.');
            }
        }
 
        DB::transaction(function () use ($booking) {
            foreach ($booking->products as $product) {
                $product->decrement('stock', $product->pivot->quantity);
            }
 
            $booking->update(['status' => 'disewa']);
        });
 
        return back()->with('success', 'Sewa disetujui dan barang diserahkan.');
    }
 
    public function reject(Booking $booking)
    {
        $this->authorizeAdmin();
 
        if ($booking->status !== 'menunggu') {
            return back()->with('error',
                'Hanya sewa berstatus menunggu yang dapat ditolak.');
        }
 
        $booking->update(['status' => 'ditolak']);
 
        return back()->with('success', 'Sewa ditolak.');
    }
 
    public function returnItem(Request $request, Booking $booking)
    {
        $this->authorizeAdmin();
 
        if ($booking->status !== 'disewa') {
            return back()->with('error',
                'Hanya sewa berstatus disewa yang dapat dikembalikan.');
        }
 
        $data = $request->validate([
            'item_condition' => ['required', 'in:baik,rusak ringan,rusak berat'],
            'damage_fee'     => ['nullable', 'numeric', 'min:0'],
            'note'           => ['nullable', 'string', 'max:500'],
        ]);
 
        $today     = now()->startOfDay();
        $lateDays  = max(0, (int) $booking->end_date->diffInDays($today, false));
        $lateFee   = $lateDays * self::DENDA_PER_HARI;
        $damageFee = (float) ($data['damage_fee'] ?? 0);
 
        $booking->load('products');
 
        DB::transaction(function () use ($booking, $data, $today, $lateDays, $lateFee,
            $damageFee) {
            $return = BookingReturn::create([
                'booking_id'     => $booking->id,
                'returned_at'    => $today->toDateString(),
                'late_days'      => $lateDays,
                'item_condition' => $data['item_condition'],
                'note'           => $data['note'] ?? null,
            ]);
 
            if ($lateFee > 0) {
                Penalty::create([
                    'booking_id'  => $booking->id,
                    'return_id'   => $return->id,
                    'type'        => 'terlambat',
                    'amount'      => $lateFee,
                    'description' => 'Terlambat ' . $lateDays . ' hari',
                ]);
            }
 
            if ($damageFee > 0) {
                Penalty::create([
                    'booking_id'  => $booking->id,
                    'return_id'   => $return->id,
                    'type'        => 'kerusakan',
                    'amount'      => $damageFee,
                    'description' => 'Kondisi barang: ' . $data['item_condition'],
                ]);
            }
 
            foreach ($booking->products as $product) {
                $product->increment('stock', $product->pivot->quantity);
            }
 
            $booking->update(['status' => 'dikembalikan']);
        });
 
        return back()->with('success', 'Barang dikembalikan. Total denda: Rp '
            . number_format($lateFee + $damageFee, 0, ',', '.'));
    }
}
