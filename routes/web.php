<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// AUTH (CUSTOM)
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Admin
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

// Customer
use App\Http\Controllers\Customer\CustomerController;

// Public / Flight
use App\Http\Controllers\FlightController;

// Booking & Payment
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;


/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/', [FlightController::class, 'index'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| AUTH CUSTOMER (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


/*
|--------------------------------------------------------------------------
| FLIGHT SEARCH (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/search', [FlightController::class, 'search'])
        ->name('flight.search');

    Route::get('/search-flights', [FlightController::class, 'search'])
        ->name('tickets.search');
});


/*
|--------------------------------------------------------------------------
| BOOKING PAGE (DETAIL FLIGHT)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/booking/{id}', [FlightController::class, 'booking'])
        ->name('booking.create');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD DEFAULT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return redirect()->route('customer.home');
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| CUSTOMER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/customer/home', [CustomerController::class, 'index'])
        ->name('customer.home');

    Route::get('/customer/tiket/{id}', [CustomerController::class, 'show'])
        ->name('customer.tiket.show');

    Route::post('/customer/tiket/{id}/pesan', [CustomerController::class, 'pesan'])
        ->name('customer.tiket.pesan');

    Route::get('/customer/pesanan', [CustomerController::class, 'pesanan'])
        ->name('customer.pesanan');

    Route::get('/customer/checkout/{id}', [CustomerController::class, 'checkout'])
        ->name('customer.checkout');

    Route::post('/customer/checkout/{id}', [CustomerController::class, 'checkoutProcess'])
        ->name('customer.checkout.process');

    Route::get('/customer/e-ticket/{id}', [CustomerController::class, 'eTicket'])
        ->name('customer.eticket');

    Route::get('/customer/e-ticket/{id}/download', [CustomerController::class, 'downloadEticket'])
        ->name('customer.eticket.download');
});


/*
|--------------------------------------------------------------------------
| BOOKING & PAYMENT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::post('/booking/{flight}', [BookingController::class, 'storeFromFlight'])
        ->name('booking.store');

    Route::post('/pay', [PaymentController::class, 'pay'])
        ->name('payment.pay');

    Route::get('/e-ticket/{id}/download', [BookingController::class, 'downloadEticket'])
        ->name('eticket.download');
});


/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::resource('tiket', TiketController::class);

        Route::get('/tiket/{id}/status', [TiketController::class, 'showStatus'])
            ->name('tiket.status');

        Route::put('/tiket/{id}/status', [TiketController::class, 'updateStatusManual'])
            ->name('tiket.updateStatusManual');

        Route::post('/tiket/{id}/cycle', [TiketController::class, 'cycleStatus'])
            ->name('tiket.cycleStatus');
    });


/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect('/')
        ->with('error', 'Halaman tidak ditemukan.');
});
