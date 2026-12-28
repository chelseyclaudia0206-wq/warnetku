<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pelanggan - WarnetKu</title>

    <!-- Menghubungkan halaman dengan CSS utama WarnetKu -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- Navigasi bagian atas -->
    <div class="navbar">

        <h2>Warnet<span class="brand-accent">Ku</span> | Pelanggan</h2>

        <!-- Form untuk melakukan logout -->
        <form action="{{ route('logout') }}" method="POST">

            <!-- Perlindungan keamanan form Laravel -->
            @csrf

            <button type="submit" class="btn-logout">
                Logout
            </button>

        </form>

    </div>

    <!-- Konten utama dashboard pelanggan -->
    <div class="container">

        <!-- Menampilkan nama pelanggan yang sedang login -->
        <div class="welcome">

            <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

            <p>
                Pesan komputer warnet secara online
                dengan mudah melalui WarnetKu.
            </p>

        </div>

        <h2>Menu Pelanggan</h2>

        <div class="menu">

            <!-- Menu daftar komputer -->
            <div class="card">

                <h3>Daftar Komputer</h3>

                <p>
                    Melihat daftar komputer, harga sewa,
                    dan ketersediaan komputer warnet.
                </p>

                <a href="{{ route('komputer.daftar') }}" class="btn-primary">Lihat daftar komputer</a>

            </div>

            <!-- Menu pemesanan komputer -->
            <div class="card">

                <h3>Pesan Komputer</h3>

                <p>
                    Melakukan pemesanan komputer berdasarkan
                    durasi sewa yang diinginkan.
                </p>

                <span class="status">Dalam pengembangan</span>

            </div>

            <!-- Menu riwayat pemesanan pelanggan -->
            <div class="card">

                <h3>Pesanan Saya</h3>

                <p>
                    Melihat riwayat dan status pemesanan
                    yang telah dilakukan.
                </p>

                <span class="status">Dalam pengembangan</span>

            </div>

            <!-- Menu diskon berdasarkan durasi sewa -->
            <div class="card">

                <h3>Promo dan Diskon</h3>

                <p>
                    Melihat informasi diskon berdasarkan
                    durasi penyewaan komputer.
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