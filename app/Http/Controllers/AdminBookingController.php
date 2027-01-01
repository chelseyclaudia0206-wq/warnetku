<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. PEMERIKSAAN HAK AKSES ADMIN
    |--------------------------------------------------------------------------
    */

    // Memastikan hanya Admin yang dapat mengakses fitur ini.
    private function cekAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->isAdmin(),
            403,
            'Akses ditolak. Khusus Admin.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. MENAMPILKAN DAFTAR PEMESANAN
    |--------------------------------------------------------------------------
    */

    // Menampilkan seluruh pesanan pelanggan kepada Admin.
    public function index()
    {
        // Memeriksa hak akses Admin.
        $this->cekAdmin();

        // Mengambil data pesanan beserta komputer dan pelanggan.
        $bookings = Booking::with(['computer', 'user'])
            ->latest()
            ->get();

        // Menampilkan halaman Kelola Pemesanan.
        return view('admin.bookings.index', compact('bookings'));
    }


    /*
    |--------------------------------------------------------------------------
    | 3. MEMPERBARUI STATUS PEMESANAN
    |--------------------------------------------------------------------------
    */

    // Memproses tindakan Admin untuk menerima atau menolak pesanan.
    public function updateStatus(Request $request, Booking $booking)
    {
        // Memastikan hanya Admin yang dapat mengubah status.
        $this->cekAdmin();

        // Memvalidasi status dan alasan penolakan.
        $data = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'alasan_penolakan' => [
                'required_if:status,ditolak',
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'status.required' => 'Status pemesanan wajib dipilih.',
            'status.in' => 'Status pemesanan tidak valid.',
            'alasan_penolakan.required_if' =>
                'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' =>
                'Alasan penolakan maksimal 1000 karakter.',
        ]);

        // Memastikan pesanan belum pernah diproses.
        if ($booking->status !== 'dipesan') {
            return back()->withErrors([
                'status' => 'Pesanan ini sudah diproses sebelumnya.',
            ]);
        }

        // Memperbarui status pesanan.
        $booking->status = $data['status'];

        // Menyimpan alasan jika pesanan ditolak.
        // Jika diterima, alasan penolakan dikosongkan.
        $booking->alasan_penolakan =
            $data['status'] === 'ditolak'
                ? $data['alasan_penolakan']
                : null;

        // Menyimpan perubahan ke database.
        $booking->save();

        // Menentukan pesan berdasarkan tindakan Admin.
        $pesan = $data['status'] === 'diterima'
            ? 'Pesanan berhasil diterima.'
            : 'Pesanan berhasil ditolak beserta alasannya.';

        // Kembali ke halaman Kelola Pemesanan.
        return redirect()->route('admin.bookings.index')
            ->with('success', $pesan);
    }


    /*
    |--------------------------------------------------------------------------
    | 4. MENAMPILKAN RIWAYAT TRANSAKSI
    |--------------------------------------------------------------------------
    */

    // Menampilkan seluruh riwayat pemesanan kepada Admin.
    public function transactions()
    {
        // Memastikan hanya Admin yang dapat mengakses.
        $this->cekAdmin();

        // Mengambil data pesanan beserta pelanggan dan komputer.
        $transactions = Booking::with(['user', 'computer'])
            ->latest()
            ->get();

        // Menampilkan halaman Riwayat Transaksi.
        return view(
            'admin.transactions.index',
            compact('transactions')
        );
    }
}