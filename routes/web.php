
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Penyewa\DashboardController;
use App\Http\Controllers\Penyewa\ProfileController;
use App\Http\Controllers\Penyewa\BookingController;
use App\Http\Controllers\Penyewa\PaymentController;
use App\Http\Controllers\Penyewa\ReviewController;
use App\Http\Middleware\RequireRenterLogin;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('penyewa.dashboard');
});

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');

// Dashboard
Route::get('/penyewa/dashboard', [DashboardController::class, 'index'])
    ->name('penyewa.dashboard');

Route::get('/penyewa/property/{id}', [DashboardController::class, 'show'])
    ->name('penyewa.property.show');

// Route khusus penyewa yang sudah login
Route::middleware(RequireRenterLogin::class)->group(function () {

    // Profile
    Route::get('/penyewa/profile', [ProfileController::class, 'index'])
        ->name('penyewa.profile');

    Route::get('/penyewa/profile/edit', [ProfileController::class, 'edit'])
        ->name('penyewa.profile.edit');

    Route::post('/penyewa/profile/update', [ProfileController::class, 'update'])
        ->name('penyewa.profile.update');

    // Booking
    Route::get('/penyewa/booking/create', [BookingController::class, 'create'])
        ->name('penyewa.booking.create');

    Route::post('/penyewa/booking', [BookingController::class, 'store'])
        ->name('penyewa.booking.store');

    Route::get('/penyewa/riwayat', [BookingController::class, 'index'])
        ->name('penyewa.riwayat');

    Route::patch('/penyewa/booking/{id}/update', [BookingController::class, 'update'])
        ->name('penyewa.booking.update');

    Route::patch('/penyewa/booking/{id}/cancel', [BookingController::class, 'cancel'])
        ->name('penyewa.booking.cancel');

    Route::patch('/penyewa/booking/{id}/hide', [BookingController::class, 'hide'])
        ->name('penyewa.booking.hide');

    // Payment
    Route::get('/penyewa/booking/{id}/payment', [PaymentController::class, 'create'])
        ->name('penyewa.payment.create');

    Route::post('/penyewa/booking/{id}/payment', [PaymentController::class, 'store'])
        ->name('penyewa.payment.store');

    // Honest Review
    Route::post('/penyewa/review', [ReviewController::class, 'store'])
        ->name('penyewa.review.store');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});
