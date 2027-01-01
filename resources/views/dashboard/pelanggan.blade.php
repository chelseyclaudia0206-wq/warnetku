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

                <!-- Mengarahkan pelanggan ke daftar komputer -->
                <a href="{{ route('komputer.daftar') }}" class="btn-primary">
                    Lihat Daftar Komputer
                </a>

            </div>

            <!-- Menu pemesanan komputer -->
            <div class="card">

                <h3>Pesan Komputer</h3>

                <p>
                    Melakukan pemesanan komputer berdasarkan
                    durasi sewa yang diinginkan.
                </p>

                <!-- Mengarahkan pelanggan ke form booking -->
                <a href="{{ route('booking.create') }}" class="btn-primary">
                    Pesan Sekarang
                </a>

            </div>

            <!-- Menu riwayat pemesanan pelanggan -->
            <div class="card">

                <h3>Pesanan Saya</h3>

                <p>
                    Melihat riwayat dan status pemesanan
                    yang telah dilakukan.
                </p>

                <!-- Mengarahkan pelanggan ke riwayat booking -->
                <a href="{{ route('booking.index') }}" class="btn-primary">
                    Lihat Pesanan
                </a>

            </div>

            <!-- Menu diskon berdasarkan durasi sewa -->
            <div class="card">

                <h3>Promo dan Diskon</h3>

                <p>
                    Nikmati potongan harga berdasarkan
                    durasi penyewaan komputer.
                </p>

                <!-- Informasi diskon sesuai BookingController -->
                <p>
                    <strong style="color: var(--success);">
                        3-4 jam: Diskon 10%
                    </strong>
                </p>

                <p>
                    <strong style="color: var(--success);">
                        5-12 jam: Diskon 20%
                    </strong>
                </p>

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