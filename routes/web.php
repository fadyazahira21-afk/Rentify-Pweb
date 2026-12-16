<?php
 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManageBookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
 
// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');
 
// Hanya tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
 
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
 
// Hanya pengguna login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 
    // Customer: ajukan dan lihat sewa miliknya
    Route::resource('bookings', BookingController::class)
        ->only(['index', 'create', 'store', 'show']);
 
    // Customer: beri tahu admin bahwa barang dikembalikan
    Route::patch('/bookings/{booking}/request-return', [BookingController::class, 'requestReturn'])
        ->name('bookings.request-return');
 
    // Customer: kirim pembayaran dan beri ulasan
    Route::post('/bookings/{booking}/payments', [PaymentController::class, 'store'])
        ->name('payments.store');
    Route::post('/bookings/{booking}/products/{product}/review',
        [ReviewController::class, 'store'])->name('reviews.store');
 
    // Admin: pembatasan role dilakukan di dalam controller (authorizeAdmin)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
 
        Route::get('/bookings', [ManageBookingController::class, 'index'])
            ->name('bookings.index');
        Route::patch('/payments/{payment}/verify',
            [ManageBookingController::class, 'verifyPayment'])->name('payments.verify');
        Route::patch('/payments/{payment}/reject',
            [ManageBookingController::class, 'rejectPayment'])->name('payments.reject');
        Route::patch('/bookings/{booking}/approve',
            [ManageBookingController::class, 'approve'])->name('bookings.approve');
        Route::patch('/bookings/{booking}/reject',
            [ManageBookingController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{booking}/return',
            [ManageBookingController::class, 'returnItem'])->name('bookings.return');
    });
});
