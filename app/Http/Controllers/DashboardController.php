<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Menampilkan dashboard berdasarkan role pengguna
    public function index()
    {
        // Mengambil data pengguna yang sedang login
        $user = Auth::user();

        // Jika pengguna belum login
        if ($user == null) {
            return redirect()->route('login');
        }

        // Jika pengguna memiliki role admin
        if ($user->role == 'admin') {

            // Menampilkan halaman dashboard admin
            return view('dashboard.admin');
        }

        // Jika pengguna memiliki role pelanggan
        if ($user->role == 'pelanggan') {

            // Menampilkan halaman dashboard pelanggan
            return view('dashboard.pelanggan');
        }

        // Menolak akses jika role tidak sesuai
        abort(403);
    }
}