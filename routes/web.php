<?php

// Mengimpor Route untuk mendefinisikan alamat halaman website.
use Illuminate\Support\Facades\Route;

// Mengimpor seluruh controller yang digunakan WarnetKu.
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminBookingController;


/*
|--------------------------------------------------------------------------
| 1. HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

// Mengarahkan pengguna ke halaman login ketika membuka website.
Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| 2. REGISTRASI DAN LOGIN
|--------------------------------------------------------------------------
*/

// Menampilkan halaman registrasi pelanggan.
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Memproses registrasi pelanggan.
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Menampilkan halaman login.
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Memproses login Admin maupun Pelanggan.
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Memproses logout pengguna yang sudah login.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| 3. DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

// Menampilkan dashboard khusus Admin.
Route::get('/admin/dashboard', function () {

    // Memastikan pengguna memiliki role Admin.
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Akses ditolak. Khusus Admin.');
    }

    // Memanggil DashboardController untuk menampilkan dashboard.
    return app(DashboardController::class)->index();

})->middleware('auth')->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| 4. DASHBOARD PELANGGAN
|--------------------------------------------------------------------------
*/

// Menampilkan dashboard khusus Pelanggan.
Route::get('/pelanggan/dashboard', function () {

    // Memastikan pengguna memiliki role Pelanggan.
    if (!auth()->user()->isPelanggan()) {
        abort(403, 'Akses ditolak. Khusus Pelanggan.');
    }

    // Memanggil DashboardController untuk menampilkan dashboard.
    return app(DashboardController::class)->index();

})->middleware('auth')->name('pelanggan.dashboard');


/*
|--------------------------------------------------------------------------
| 5. MANAJEMEN KOMPUTER
|--------------------------------------------------------------------------
*/

// Menampilkan daftar komputer.
Route::get('/komputer', [ComputerController::class, 'daftar'])
    ->middleware('auth')
    ->name('komputer.daftar');

// Mengelompokkan seluruh route pengelolaan komputer.
Route::middleware('auth')->group(function () {

    // Menyediakan fitur CRUD komputer.
    // index   = menampilkan daftar komputer.
    // create  = menampilkan form tambah komputer.
    // store   = menyimpan komputer baru.
    // edit    = menampilkan form edit komputer.
    // update  = memperbarui data komputer.
    // destroy = menghapus komputer.
    Route::resource('admin/computers', ComputerController::class)
        ->names('computers')
        ->except('show');

    // Mengubah status komputer.
    Route::patch(
        '/admin/computers/{computer}/status',
        [ComputerController::class, 'status']
    )->name('computers.status');

});


/*
|--------------------------------------------------------------------------
| 6. PEMESANAN KOMPUTER PELANGGAN
|--------------------------------------------------------------------------
*/

// Seluruh route pemesanan membutuhkan autentikasi.
Route::middleware('auth')->group(function () {

    // Menampilkan riwayat pemesanan pelanggan.
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    // Menampilkan form pemesanan komputer.
    Route::get('/booking/buat', [BookingController::class, 'create'])
        ->name('booking.create');

    // Menghitung harga dan diskon sebelum konfirmasi.
    // Data belum disimpan ke database.
    Route::post('/booking/hitung', [BookingController::class, 'hitung'])
        ->name('booking.hitung');

    // Menyimpan pesanan setelah pelanggan melakukan konfirmasi.
    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

});


/*
|--------------------------------------------------------------------------
| 7. KELOLA PESANAN DAN TRANSAKSI ADMIN
|--------------------------------------------------------------------------
*/

// Mengelompokkan seluruh route pengelolaan pesanan Admin.
// Middleware auth memastikan pengguna sudah login.
// Prefix admin membuat URL diawali /admin.
// Name admin membuat nama route diawali admin.
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Menampilkan seluruh daftar pemesanan pelanggan.
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        // Mengubah status pesanan menjadi diterima atau ditolak.
        Route::patch(
            '/bookings/{booking}/status',
            [AdminBookingController::class, 'updateStatus']
        )->name('bookings.status');

        // Menampilkan seluruh riwayat transaksi pemesanan.
        Route::get('/transactions', [AdminBookingController::class, 'transactions'])
            ->name('transactions.index');

    });