<?php

use Illuminate\Support\Facades\Route;

// Admin
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\AuthController;

// Customer
use App\Http\Controllers\Customer\CustomerController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA (LANDING PAGE TRAVELOKA STYLE)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing.index');
})->name('landing');


/*
|--------------------------------------------------------------------------
| SEARCH TIKET (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/cari-tiket', [CustomerController::class, 'searchPage'])
    ->name('cari.tiket');

Route::get('/cari', [CustomerController::class, 'search'])
    ->name('search.tiket');


/*
|--------------------------------------------------------------------------
| AUTH BREEZE
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ROUTE CUSTOMER (WAJIB LOGIN)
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

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT TRAVELOKA STYLE
    |--------------------------------------------------------------------------
    */
    Route::get('/customer/checkout/{id}', [CustomerController::class, 'checkout'])
        ->name('customer.checkout');

    Route::post('/customer/checkout/{id}', [CustomerController::class, 'checkoutProcess'])
        ->name('customer.checkout.process');

    /*
    |--------------------------------------------------------------------------
    | E-TICKET + QR CODE
    |--------------------------------------------------------------------------
    */
    Route::get('/customer/e-ticket/{id}', [CustomerController::class, 'eTicket'])
        ->name('customer.eticket');

    Route::get('/customer/e-ticket/{id}/download', [CustomerController::class, 'downloadEticket'])
        ->name('customer.eticket.download');
});


/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (KHUSUS ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // CRUD Tiket
        Route::resource('tiket', TiketController::class);

        /*
        |--------------------------------------------------------------------------
        | STATUS PESAWAT
        |--------------------------------------------------------------------------
        */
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
    return redirect('/')->with('error', 'Halaman tidak ditemukan.');
});
