<?php

namespace App\Http\Controllers;

// Mengimpor Request untuk mengambil data dari form.
use Illuminate\Http\Request;

// Mengimpor Auth untuk mengatur proses login dan logout.
use Illuminate\Support\Facades\Auth;

// Mengimpor model User untuk menyimpan data pengguna.
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman registrasi pelanggan.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran pelanggan baru.
     */
    public function register(Request $request)
    {
        // Memeriksa apakah data yang dimasukkan sudah sesuai.
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Membuat akun pelanggan baru.
        // Role tidak diisi karena database otomatis memberikan
        // role pelanggan melalui nilai default migration.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // Langsung login setelah berhasil mendaftar.
        Auth::login($user);

        // Memperbarui session untuk keamanan.
        $request->session()->regenerate();

        // Mengarahkan pelanggan ke halaman dashboard.
        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Registrasi berhasil!');
    }

    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login Admin dan Pelanggan.
     */
    public function login(Request $request)
    {
        // Memeriksa data login.
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Memeriksa kecocokan email dan password.
        if (Auth::attempt($credentials)) {

            // Memperbarui session setelah login berhasil.
            $request->session()->regenerate();

            // Mengambil data pengguna yang sedang login.
            $user = Auth::user();

            // Jika pengguna adalah Admin,
            // arahkan ke dashboard Admin.
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // Jika bukan Admin, arahkan ke dashboard Pelanggan.
            return redirect()->route('pelanggan.dashboard');
        }

        // Jika login gagal, tampilkan pesan kesalahan.
        return back()
            ->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        // Mengakhiri sesi login pengguna.
        Auth::logout();

        // Menghapus session lama.
        $request->session()->invalidate();

        // Membuat token keamanan session baru.
        $request->session()->regenerateToken();

        // Mengarahkan pengguna kembali ke halaman login.
        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}