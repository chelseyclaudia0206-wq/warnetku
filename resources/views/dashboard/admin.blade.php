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

        <h2>Warnet<span class="brand-accent">Ku</span> | Admin</h2>

        <!-- Form untuk melakukan logout -->
        <form action="{{ route('logout') }}" method="POST">

            <!-- Perlindungan keamanan form Laravel -->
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

        <h2>Menu Pengelolaan</h2>

        <div class="menu">

            <!-- Menu pengelolaan komputer -->
            <div class="card">

                <h3>Kelola Komputer</h3>

                <p>
                    Menambah, mengubah, dan menghapus
                    data komputer warnet.
                </p>

                <a href="{{ route('computers.index') }}" class="btn-primary">Buka kelola komputer</a>

            </div>

            <!-- Menu pengelolaan pemesanan -->
            <div class="card">

                <h3>Kelola Pemesanan</h3>

                <p>
                    Melihat, menerima, dan menolak
                    pemesanan pelanggan.
                </p>

                <span class="status">Dalam pengembangan</span>

            </div>

            <!-- Menu riwayat transaksi -->
            <div class="card">

                <h3>Riwayat Transaksi</h3>

                <p>
                    Melihat riwayat transaksi
                    pemesanan komputer warnet.
                </p>

                <span class="status">Dalam pengembangan</span>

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