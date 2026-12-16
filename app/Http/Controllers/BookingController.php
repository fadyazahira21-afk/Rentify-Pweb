<?php
 
namespace App\Http\Controllers;
 
use App\Models\Booking;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
 
class BookingController extends Controller
{
    public function index()
    {
        // Admin mewakili toko, jadi tidak menyewa.
        abort_if(auth()->user()->isAdmin(), 403);

        $bookings = auth()->user()->bookings()->with('products')->latest()->paginate(10);
 
        return view('bookings.index', compact('bookings'));
    }
 
    public function create(Request $request)
    {
        // Admin mewakili toko, jadi tidak menyewa.
        abort_if(auth()->user()->isAdmin(), 403);

        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();
 
        $selected = $request->query('product');
 
        return view('bookings.create', compact('products', 'selected'));
    }
 
    public function store(Request $request)
    {
        // Admin mewakili toko, jadi tidak menyewa.
        abort_if(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'start_date'   => ['required', 'date', 'after_or_equal:today'],
            'end_date'     => ['required', 'date', 'after_or_equal:start_date'],
            'quantities'   => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:20'],
            'note'         => ['nullable', 'string', 'max:500'],
        ]);
 
        // Ambil hanya barang yang jumlahnya lebih dari 0.
        $items = collect($data['quantities'])->filter(fn ($qty) => (int) $qty > 0);
 
        if ($items->isEmpty()) {
            return back()->withInput()->with('error', 'Pilih minimal satu barang.');
        }
 
        $products = Product::whereIn('id', $items->keys())
            ->where('is_active', true)
            ->get()
            ->keyBy('id');
 
        // Hitung durasi (hari awal dan akhir sama-sama dihitung).
        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end   = Carbon::parse($data['end_date'])->startOfDay();
        $days  = (int) $start->diffInDays($end) + 1;
 
        // Periksa stok dan siapkan data pivot.
        $total = 0;
        $pivot = [];
 
        foreach ($items as $productId => $qty) {
            $qty     = (int) $qty;
            $product = $products->get($productId);
 
            if (!$product) {
                return back()->withInput()
                    ->with('error', 'Ada barang yang tidak tersedia.');
            }
 
            if ($qty > $product->stock) {
                return back()->withInput()->with('error',
                    'Stok ' . $product->name . ' tidak cukup (tersisa '
                    . $product->stock . ').');
            }
 
            $subtotal = $product->price_per_day * $qty * $days;
            $total   += $subtotal;
 
            $pivot[$productId] = [
                'quantity'      => $qty,
                'price_per_day' => $product->price_per_day,
                'subtotal'      => $subtotal,
            ];
        }
 
        $booking = DB::transaction(function () use (
            $request, $data, $start, $end, $days, $total, $pivot
        ) {
            $booking = Booking::create([
                'booking_code' => 'RNT-' . now()->format('Ymd')
                                  . '-' . Str::upper(Str::random(5)),
                'user_id'      => $request->user()->id,
                'start_date'   => $start->toDateString(),
                'end_date'     => $end->toDateString(),
                'total_days'   => $days,
                'total_price'  => $total,
                'status'       => 'menunggu',
                'note'         => $data['note'] ?? null,
            ]);
 
            $booking->products()->attach($pivot);
 
            return $booking;
        });
 
        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Pengajuan sewa terkirim dan menunggu persetujuan admin.');
    }
 
    // Hanya pemberitahuan. Status dan stok baru berubah setelah admin mengonfirmasi.
    public function requestReturn(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id() && !auth()->user()->isAdmin(), 403);

        if ($booking->status !== 'disewa' || $booking->return_requested_at) {
            return back()->with('error', 'Pengembalian tidak dapat diajukan untuk sewa ini.');
        }

        $booking->update(['return_requested_at' => now()]);

        return back()->with('success',
            'Pengembalian diajukan. Menunggu admin mengecek barang.');
    }

    public function show(Booking $booking)
    {
        // Pemilik booking atau admin yang boleh melihat.
        abort_unless(
            $booking->user_id === auth()->id() || auth()->user()->isAdmin(),
            403
        );

        $booking->load([
            'user',
            'products',
            'payments',
            'bookingReturn',
            'penalties',
            'reviews'
        ]);

        return view('bookings.show', compact('booking'));
    }
}
