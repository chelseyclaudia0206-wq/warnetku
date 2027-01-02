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

                <!-- Tombol untuk memunculkan popup promo -->
                <button type="button" class="btn-primary"
                        onclick="document.getElementById('popup-promo').showModal()">
                    Lihat Promo
                </button>

            </div>

        </div>

    </div>

    <!-- Popup promo dan diskon -->
    <dialog id="popup-promo"
            style="background: var(--card); color: var(--text); border: 1px solid var(--primary); border-radius: 16px; padding: 28px; width: 90%; max-width: 420px;">

        <h2 style="margin-top: 0; text-align: center;">🎉 Promo WarnetKu</h2>

        <div class="alert-success">
            <strong>3-4 jam: Diskon 10%</strong><br>
            Contoh 3 jam: <s>Rp15.000</s> jadi Rp13.500
        </div>

        <div class="alert-success">
            <strong>5-12 jam: Diskon 20%</strong><br>
            Contoh 5 jam: <s>Rp25.000</s> jadi Rp20.000
        </div>

        <p style="color: var(--text-secondary); font-size: 13px;">
            Contoh memakai harga Rp5.000 per jam.
        </p>

        <div style="display: flex; justify-content: space-between; align-items: center;">

            <!-- Tombol tutup popup -->
            <form method="dialog">
                <button class="btn-logout">Tutup</button>
            </form>

            <a href="{{ route('booking.create') }}" class="btn-primary">
                Pesan Sekarang
            </a>

        </div>

    </dialog>

    <!-- Bagian bawah website -->
    <footer class="footer">
        &copy; {{ date('Y') }} WarnetKu.
        All Rights Reserved.
    </footer>

</body>
</html>