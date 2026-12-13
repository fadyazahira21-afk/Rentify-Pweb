<?php
 
namespace App\Http\Controllers;
 
use App\Models\Booking;
use App\Models\Product;
use App\Models\User;
 
class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
 
        if ($user->isAdmin()) {
            $cards = [
                'Total Barang'   => Product::count(),
                'Total Customer' => User::where('role', 'customer')->count(),
                'Menunggu'       => Booking::where('status', 'menunggu')->count(),
                'Sedang Disewa'  => Booking::where('status', 'disewa')->count(),
            ];
            $latest = Booking::with('user')->latest()->take(5)->get();
        } else {
            $cards = [
                'Semua Sewa'    => $user->bookings()->count(),
                'Menunggu'      => $user->bookings()->where('status', 'menunggu')->count(),
                'Sedang Disewa' => $user->bookings()->where('status', 'disewa')->count(),
                'Selesai'       => $user->bookings()
                                        ->where('status', 'dikembalikan')->count(),
            ];
            $latest = $user->bookings()->with('user')->latest()->take(5)->get();
        }
 
        return view('pages.dashboard', compact('cards', 'latest'));
    }
}
