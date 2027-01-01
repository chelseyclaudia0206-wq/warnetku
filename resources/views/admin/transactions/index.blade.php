<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <!-- Mengatur tampilan agar responsif pada berbagai layar. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Judul halaman Riwayat Transaksi. -->
    <title>Riwayat Transaksi - WarnetKu</title>

    <!-- Menghubungkan halaman dengan CSS utama WarnetKu. -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- ==========================================
         NAVBAR
         ========================================== -->

    <div class="navbar">

        <!-- Identitas website dan nama halaman. -->
        <h2>Warnet<span class="brand-accent">Ku</span> | Riwayat Transaksi</h2>

        <!-- Tombol kembali ke Dashboard Admin. -->
        <a href="{{ route('admin.dashboard') }}">
            Kembali
        </a>

    </div>


    <!-- ==========================================
         KONTEN UTAMA
         ========================================== -->

    <div class="container">

        <!-- Judul dan deskripsi halaman. -->
        <div class="booking-heading">

            <h1>Riwayat Transaksi</h1>

            <p>
                Melihat seluruh riwayat pemesanan komputer
                yang dilakukan oleh pelanggan WarnetKu.
            </p>

        </div>


        <!-- ==========================================
             NOTIFIKASI
             ========================================== -->

        <!-- Menampilkan pesan jika proses berhasil. -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif


        <!-- ==========================================
             TABEL RIWAYAT TRANSAKSI
             ========================================== -->

        <div class="table-wrap">

            <table class="tabel">

                <!-- Judul kolom tabel transaksi. -->
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Komputer</th>
                        <th>Waktu Mulai</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th>Diskon</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <!-- Isi tabel transaksi. -->
                <tbody>

                    <!-- Mengulang seluruh data transaksi dari database. -->
                    @forelse ($transactions as $t)

                        <tr>

                            <!-- Nomor urut data transaksi. -->
                            <td>{{ $loop->iteration }}</td>

                            <!-- ID transaksi berdasarkan ID booking. -->
                            <td>#{{ $t->id }}</td>

                            <!-- Nama dan email pelanggan. -->
                            <td>
                                {{ $t->user->name ?? 'Pelanggan tidak tersedia' }}
                                <br>
                                <small>
                                    {{ $t->user->email ?? '-' }}
                                </small>
                            </td>

                            <!-- Nama komputer yang dipesan. -->
                            <td>
                                {{ $t->computer->nama ?? 'Komputer tidak tersedia' }}
                            </td>

                            <!-- Tanggal dan waktu mulai penyewaan. -->
                            <td>
                                {{ \Carbon\Carbon::parse($t->waktu_mulai)->format('d/m/Y H:i') }}
                            </td>

                            <!-- Durasi penyewaan komputer. -->
                            <td>{{ $t->durasi }} jam</td>

                            <!-- Harga sebelum mendapatkan diskon. -->
                            <td>
                                Rp{{ number_format($t->total_harga, 0, ',', '.') }}
                            </td>

                            <!-- Nominal diskon pelanggan. -->
                            <td>
                                Rp{{ number_format($t->diskon, 0, ',', '.') }}
                            </td>

                            <!-- Total pembayaran setelah diskon. -->
                            <td>
                                <strong>
                                    Rp{{ number_format($t->total_bayar, 0, ',', '.') }}
                                </strong>
                            </td>

                            <!-- Status transaksi berdasarkan database. -->
                            <td>
                                <span class="badge {{ $t->status }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>

                        </tr>

                    <!-- Ditampilkan jika belum ada transaksi. -->
                    @empty

                        <tr>
                            <td colspan="10" style="text-align: center;">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- ==========================================
         FOOTER
         ========================================== -->

    <footer class="footer">

        &copy; {{ date('Y') }} WarnetKu.
        All Rights Reserved.

    </footer>

</body>
</html>