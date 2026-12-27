<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
| Ketika pengguna membuka website WarnetKu,
| pengguna akan diarahkan ke halaman login.
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| ROUTE REGISTRASI DAN LOGIN
|--------------------------------------------------------------------------
*/

// Menampilkan halaman registrasi pelanggan.
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Memproses data registrasi pelanggan.
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Menampilkan halaman login.
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Memproses login Admin dan Pelanggan.
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Memproses logout pengguna yang sudah login.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

// Menampilkan dashboard khusus Admin.
Route::get('/admin/dashboard', function () {

    // Memastikan pengguna memiliki role admin.
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Akses ditolak. Khusus Admin.');
    }

    // Memanggil DashboardController.
    return app(DashboardController::class)->index();

})->middleware('auth')->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| DASHBOARD PELANGGAN
|--------------------------------------------------------------------------
*/

// Menampilkan dashboard khusus Pelanggan.
Route::get('/pelanggan/dashboard', function () {

    // Memastikan pengguna memiliki role pelanggan.
    if (!auth()->user()->isPelanggan()) {
        abort(403, 'Akses ditolak. Khusus Pelanggan.');
    }

    // Memanggil DashboardController.
    return app(DashboardController::class)->index();

})->middleware('auth')->name('pelanggan.dashboard');


/*
|--------------------------------------------------------------------------
| PEMESANAN KOMPUTER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Riwayat pesanan pelanggan.
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    // Form pemesanan.
    Route::get('/booking/buat', [BookingController::class, 'create'])
        ->name('booking.create');

    // Menyimpan pesanan.
    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');
});