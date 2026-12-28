<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComputerController;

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
| MANAJEMEN KOMPUTER
|--------------------------------------------------------------------------
*/

// Daftar komputer untuk pelanggan.
Route::get('/komputer', [ComputerController::class, 'daftar'])
    ->name('komputer.daftar');

// CRUD komputer khusus Admin.
Route::resource('admin/computers', ComputerController::class)
    ->names('computers')
    ->except('show');

// Mengganti status komputer.
Route::patch('/admin/computers/{computer}/status', [ComputerController::class, 'status'])
    ->name('computers.status');
