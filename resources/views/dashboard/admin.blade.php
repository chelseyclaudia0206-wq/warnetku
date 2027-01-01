<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - WarnetKu</title>

    <!-- Menghubungkan halaman dengan CSS utama WarnetKu -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- Navigasi bagian atas -->
    <div class="navbar">

        <!-- Identitas website dan jenis pengguna -->
        <h2>Warnet<span class="brand-accent">Ku</span> | Admin</h2>

        <!-- Form untuk melakukan logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn-logout">
                Logout
            </button>
        </form>

    </div>

    <!-- Konten utama dashboard -->
    <div class="container">

        <!-- Menampilkan nama admin yang sedang login -->
        <div class="welcome">

            <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

            <p>
                Kelola komputer dan pemesanan pelanggan
                melalui Dashboard Admin WarnetKu.
            </p>

        </div>

        <!-- Judul bagian menu -->
        <h2>Menu Pengelolaan</h2>

        <!-- Menampilkan seluruh menu pengelolaan -->
        <div class="menu">

            <!-- MENU 1: KELOLA KOMPUTER -->
            <div class="card">

                <h3>Kelola Komputer</h3>

                <p>
                    Menambah, mengubah, dan menghapus
                    data komputer warnet.
                </p>

                <!-- Mengarahkan admin ke halaman CRUD komputer -->
                <a href="{{ route('computers.index') }}"
                   class="btn-primary">
                    Buka Kelola Komputer
                </a>

            </div>


            <!-- MENU 2: KELOLA PEMESANAN -->
            <div class="card">

                <h3>Kelola Pemesanan</h3>

                <p>
                    Melihat daftar pesanan pelanggan,
                    menerima, atau menolak pemesanan komputer.
                </p>

                <!-- Mengarahkan admin ke halaman pengelolaan pesanan -->
                <a href="{{ route('admin.bookings.index') }}"
                   class="btn-primary">
                    Buka Kelola Pemesanan
                </a>

            </div>


            <!-- MENU 3: RIWAYAT TRANSAKSI -->
            <div class="card">

                <h3>Riwayat Transaksi</h3>

                <p>
                    Melihat seluruh riwayat transaksi,
                    harga sewa, diskon, dan total pembayaran pelanggan.
                </p>

                <!-- Mengarahkan Admin ke halaman Riwayat Transaksi. -->
                <a href="{{ route('admin.transactions.index') }}" class="btn-primary">
                    Lihat Riwayat Transaksi
                </a>

            </div>

        </div>

    </div>

    <!-- Bagian bawah website -->
    <footer class="footer">

        &copy; {{ date('Y') }} WarnetKu.
        All Rights Reserved.

    </footer>

</body>
</html>