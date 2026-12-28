<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

// Mengarahkan pengguna ke halaman login.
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
| MANAJEMEN KOMPUTER
|--------------------------------------------------------------------------
*/

// Daftar komputer untuk pengguna yang sudah login.
Route::get('/komputer', [ComputerController::class, 'daftar'])
    ->middleware('auth')
    ->name('komputer.daftar');

// Route pengelolaan komputer.
Route::middleware('auth')->group(function () {

    // CRUD komputer.
    Route::resource('admin/computers', ComputerController::class)
        ->names('computers')
        ->except('show');

    // Mengganti status komputer.
    Route::patch(
        '/admin/computers/{computer}/status',
        [ComputerController::class, 'status']
    )->name('computers.status');

});


/*
|--------------------------------------------------------------------------
| PEMESANAN KOMPUTER
|--------------------------------------------------------------------------
*/

// Route pemesanan untuk pengguna yang sudah login.
Route::middleware('auth')->group(function () {

    // Riwayat pesanan pelanggan.
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    // Menampilkan form pemesanan.
    Route::get('/booking/buat', [BookingController::class, 'create'])
        ->name('booking.create');

    // Menyimpan pesanan pelanggan.
    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

});