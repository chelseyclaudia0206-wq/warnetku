<?php

namespace App\Http\Controllers;

// Mengimpor model untuk mengelola data pemesanan dan komputer.
use App\Models\Booking;
use App\Models\Computer;

// Mengimpor Carbon untuk mengolah tanggal dan waktu.
use Carbon\Carbon;

// Mengimpor Request untuk menerima data dari form.
use Illuminate\Http\Request;

// Mengimpor Auth untuk mengetahui pengguna yang sedang login.
use Illuminate\Support\Facades\Auth;

// Mengimpor DB untuk menjalankan transaksi database.
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. PEMERIKSAAN HAK AKSES PELANGGAN
    |--------------------------------------------------------------------------
    */

    // Memastikan hanya pelanggan yang sudah login
    // yang dapat melakukan pemesanan komputer.
    private function cekPelanggan(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->isPelanggan(),
            403,
            'Akses ditolak. Khusus pelanggan.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. MENAMPILKAN FORM PEMESANAN
    |--------------------------------------------------------------------------
    */

    // Menampilkan halaman form pemesanan komputer.
    public function create()
    {
        // Memeriksa hak akses pelanggan.
        $this->cekPelanggan();

        // Mengambil komputer yang statusnya tersedia.
        // Komputer yang sedang digunakan tidak ditampilkan.
        $computers = Computer::where('status', 'tersedia')
            ->orderBy('nama')
            ->get();

        // Mengirim daftar komputer ke halaman form pemesanan.
        return view('booking.create', compact('computers'));
    }


    /*
    |--------------------------------------------------------------------------
    | 3. VALIDASI DATA PEMESANAN
    |--------------------------------------------------------------------------
    */

    // Memeriksa apakah data yang dimasukkan pelanggan
    // sudah sesuai dengan ketentuan sistem.
    private function validasiBooking(Request $request): array
    {
        return $request->validate([

            // Komputer wajib dipilih dan harus terdaftar
            // di dalam tabel computers.
            'computer_id' => 'required|exists:computers,id',

            // Waktu mulai harus diisi dengan format datetime-local.
            // Waktu yang dipilih harus setelah waktu sekarang.
            'waktu_mulai' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after:' . now('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ],

            // Durasi penyewaan minimal 1 jam dan maksimal 12 jam.
            'durasi' => 'required|integer|min:1|max:12',

        ], [

            // Pesan kesalahan untuk pilihan komputer.
            'computer_id.required' => 'Silakan pilih komputer.',
            'computer_id.exists' => 'Komputer tidak ditemukan.',

            // Pesan kesalahan untuk waktu mulai.
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Format tanggal dan waktu tidak valid.',
            'waktu_mulai.after' => 'Waktu pemesanan harus setelah waktu sekarang.',

            // Pesan kesalahan untuk durasi penyewaan.
            'durasi.required' => 'Durasi sewa wajib diisi.',
            'durasi.integer' => 'Durasi harus berupa bilangan bulat.',
            'durasi.min' => 'Durasi minimal 1 jam.',
            'durasi.max' => 'Durasi maksimal 12 jam.',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 4. PERHITUNGAN HARGA DAN DISKON
    |--------------------------------------------------------------------------
    */

    // Menghitung biaya penyewaan berdasarkan harga komputer
    // dan durasi yang dipilih oleh pelanggan.
    private function rincianHarga(Computer $komputer, int $durasi): array
    {
        // Menghitung harga awal sebelum diskon.
        // Rumus: harga per jam x durasi penyewaan.
        $total = $komputer->harga_per_jam * $durasi;

        // Persentase diskon awal adalah 0%.
        $persen = 0;

        // Menentukan diskon berdasarkan durasi penyewaan.
        if ($durasi >= 5) {

            // Penyewaan 5 jam atau lebih mendapatkan diskon 20%.
            $persen = 20;

        } elseif ($durasi >= 3) {

            // Penyewaan 3 sampai 4 jam mendapatkan diskon 10%.
            $persen = 10;
        }

        // Menghitung nominal potongan harga.
        $diskon = intdiv($total * $persen, 100);

        // Mengembalikan hasil perhitungan dalam bentuk array.
        return [
            'harga_per_jam' => $komputer->harga_per_jam,
            'total_harga' => $total,
            'persen_diskon' => $persen,
            'diskon' => $diskon,
            'total_bayar' => $total - $diskon,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 5. PEMERIKSAAN BENTROK JADWAL
    |--------------------------------------------------------------------------
    */

    // Memeriksa apakah komputer sudah memiliki pesanan
    // pada waktu yang sama dengan pemesanan baru.
    private function cekBentrok(array $data): bool
    {
        // Mengubah waktu mulai menjadi objek Carbon.
        $mulai = Carbon::parse(
            $data['waktu_mulai'],
            'Asia/Jakarta'
        );

        // Menghitung waktu selesai berdasarkan durasi sewa.
        $selesai = $mulai->copy()->addHours(
            (int) $data['durasi']
        );

        // Mencari pesanan pada komputer yang dipilih.
        return Booking::where('computer_id', $data['computer_id'])

            // Pesanan yang ditolak atau dibatalkan tidak dihitung.
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])

            // Mengambil pesanan yang dimulai sebelum
            // waktu selesai pemesanan baru.
            ->where('waktu_mulai', '<', $selesai)

            // Memeriksa apakah waktu penyewaan saling bertabrakan.
            ->get()
            ->contains(function ($booking) use ($mulai) {

                // Menghitung waktu selesai pesanan sebelumnya.
                $akhirBooking = Carbon::parse(
                    $booking->waktu_mulai,
                    'Asia/Jakarta'
                )->addHours((int) $booking->durasi);

                // Jika pesanan lama belum selesai ketika
                // pesanan baru dimulai, berarti terjadi bentrok.
                return $akhirBooking->gt($mulai);
            });
    }


    /*
    |--------------------------------------------------------------------------
    | 6. MENGHITUNG HARGA SEBELUM KONFIRMASI
    |--------------------------------------------------------------------------
    */

    // Menghitung harga dan menampilkan halaman konfirmasi.
    // Pesanan belum disimpan ke database pada tahap ini.
    public function hitung(Request $request)
    {
        // Memastikan pengguna merupakan pelanggan.
        $this->cekPelanggan();

        // Memvalidasi data pemesanan.
        $data = $this->validasiBooking($request);

        // Mengambil data komputer berdasarkan ID.
        $komputer = Computer::findOrFail($data['computer_id']);

        // Memeriksa apakah komputer masih tersedia.
        if ($komputer->status !== 'tersedia') {
            return back()->withInput()->withErrors([
                'computer_id' => 'Maaf, komputer sedang digunakan dan tidak dapat dipesan.',
            ]);
        }

        // Memeriksa apakah jadwal komputer bertabrakan.
        if ($this->cekBentrok($data)) {
            return back()->withInput()->withErrors([
                'computer_id' => 'Komputer sudah dipesan pada waktu tersebut.',
            ]);
        }

        // Menghitung harga sewa dan diskon.
        $rincian = $this->rincianHarga(
            $komputer,
            (int) $data['durasi']
        );

        // Menampilkan halaman konfirmasi pemesanan.
        return view('booking.konfirmasi', compact(
            'data',
            'komputer',
            'rincian'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | 7. MENYIMPAN PESANAN KE DATABASE
    |--------------------------------------------------------------------------
    */

    // Menyimpan pesanan setelah pelanggan melakukan konfirmasi.
    public function store(Request $request)
    {
        // Memastikan pengguna merupakan pelanggan.
        $this->cekPelanggan();

        // Memvalidasi ulang data sebelum disimpan.
        $data = $this->validasiBooking($request);

        // Menjalankan transaksi database.
        // Jika terjadi kegagalan, perubahan akan dibatalkan.
        return DB::transaction(function () use ($data) {

            // Mengunci data komputer selama transaksi berlangsung.
            // Tujuannya untuk mengurangi risiko pemesanan bersamaan.
            $komputer = Computer::lockForUpdate()
                ->findOrFail($data['computer_id']);

            // Memeriksa kembali status komputer.
            if ($komputer->status !== 'tersedia') {
                return redirect()->route('booking.create')
                    ->withInput($data)
                    ->withErrors([
                        'computer_id' => 'Komputer sedang digunakan dan tidak dapat dipesan.',
                    ]);
            }

            // Memeriksa kembali bentrok jadwal sebelum menyimpan.
            if ($this->cekBentrok($data)) {
                return redirect()->route('booking.create')
                    ->withInput($data)
                    ->withErrors([
                        'computer_id' => 'Komputer sudah dipesan pada waktu tersebut.',
                    ]);
            }

            // Menghitung ulang harga berdasarkan data database.
            // Pelanggan tidak dapat menentukan sendiri harga dan diskon.
            $rincian = $this->rincianHarga(
                $komputer,
                (int) $data['durasi']
            );

            // Menyimpan transaksi pemesanan ke tabel bookings.
            Booking::create([

                // Mengambil ID pelanggan yang sedang login.
                'user_id' => Auth::id(),

                // Menyimpan ID komputer yang dipesan.
                'computer_id' => $komputer->id,

                // Menyimpan waktu mulai penyewaan.
                'waktu_mulai' => Carbon::parse(
                    $data['waktu_mulai'],
                    'Asia/Jakarta'
                ),

                // Menyimpan durasi penyewaan.
                'durasi' => $data['durasi'],

                // Menyimpan harga komputer per jam.
                'harga_per_jam' => $rincian['harga_per_jam'],

                // Menyimpan harga sebelum diskon.
                'total_harga' => $rincian['total_harga'],

                // Menyimpan nominal potongan harga.
                'diskon' => $rincian['diskon'],

                // Menyimpan total pembayaran setelah diskon.
                'total_bayar' => $rincian['total_bayar'],

                // Memberikan status awal pemesanan.
                'status' => 'dipesan',
            ]);

            // Mengarahkan pelanggan ke halaman riwayat pesanan
            // setelah transaksi berhasil disimpan.
            return redirect()->route('booking.index')
                ->with('success', 'Pemesanan komputer berhasil!');
        });
    }


    /*
    |--------------------------------------------------------------------------
    | 8. MENAMPILKAN RIWAYAT PEMESANAN PELANGGAN
    |--------------------------------------------------------------------------
    */

    // Menampilkan seluruh riwayat pemesanan milik pelanggan.
    public function index()
    {
        // Memastikan pengguna merupakan pelanggan.
        $this->cekPelanggan();

        // Mengambil pesanan beserta data komputer.
        $bookings = Booking::with('computer')

            // Membatasi data hanya untuk pelanggan yang login.
            ->where('user_id', Auth::id())

            // Mengurutkan pesanan dari yang terbaru.
            ->latest()

            // Mengambil seluruh data hasil pencarian.
            ->get();

        // Mengirim data pesanan ke halaman riwayat pelanggan.
        return view('booking.index', compact('bookings'));
    }
}