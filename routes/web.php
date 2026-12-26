<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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
| Route ini digunakan untuk proses autentikasi pengguna.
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
| Hanya pengguna dengan role admin yang boleh masuk.
*/

Route::get('/admin/dashboard', function () {

    // Memeriksa apakah pengguna yang login adalah Admin.
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Akses ditolak. Khusus Admin.');
    }

    return 'Dashboard Admin WarnetKu';

})->middleware('auth')->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| DASHBOARD PELANGGAN
|--------------------------------------------------------------------------
| Hanya pengguna dengan role pelanggan yang boleh masuk.
*/

Route::get('/pelanggan/dashboard', function () {

    // Memeriksa apakah pengguna yang login adalah Pelanggan.
    if (!auth()->user()->isPelanggan()) {
        abort(403, 'Akses ditolak. Khusus Pelanggan.');
    }

    return 'Dashboard Pelanggan WarnetKu';

})->middleware('auth')->name('pelanggan.dashboard');