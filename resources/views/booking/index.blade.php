<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Saya - WarnetKu</title>

    <!-- Menghubungkan halaman dengan CSS utama WarnetKu. -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- ==========================================
         NAVBAR
         ========================================== -->

    <div class="navbar">

        <!-- Identitas website. -->
        <h2>
            Warnet<span class="brand-accent">Ku</span> | Pesanan Saya
        </h2>

        <!-- Kembali ke dashboard pelanggan. -->
        <a href="{{ route('pelanggan.dashboard') }}">
            Kembali
        </a>

    </div>


    <!-- ==========================================
         KONTEN UTAMA
         ========================================== -->

    <main class="container booking-page">

        <!-- Judul halaman riwayat pemesanan. -->
        <div class="booking-heading">
            <h1>Riwayat Pemesanan</h1>

            <p>
                Lihat seluruh pesanan komputer dan status
                penyewaan yang telah Anda lakukan.
            </p>
        </div>


        <!-- ==========================================
             NOTIFIKASI
             ========================================== -->

        <!-- Menampilkan pesan keberhasilan. -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Menampilkan pesan kesalahan. -->
        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


        <!-- ==========================================
             DAFTAR PESANAN PELANGGAN
             ========================================== -->

        <div class="booking-list">

            <!-- Mengulang seluruh data pesanan pelanggan. -->
            @forelse ($bookings as $b)

                <article class="booking-card">

                    <!-- HEADER PESANAN -->
                    <div class="booking-header">

                        <div>

                            <!-- Menampilkan nama komputer. -->
                            <h3>
                                {{ $b->computer->nama ?? 'Komputer tidak tersedia' }}
                            </h3>

                            <!-- Menampilkan nomor pesanan. -->
                            <span class="booking-number">
                                Pesanan #{{ $b->id }}
                            </span>

                        </div>

                        <!-- Menampilkan status pesanan. -->
                        <span class="booking-status booking-status-{{ $b->status }}">
                            {{ ucfirst($b->status) }}
                        </span>

                    </div>


                    <!-- ==================================
                         INFORMASI PENYEWAAN
                         ================================== -->

                    <div class="booking-section">

                        <h4>Informasi Penyewaan</h4>

                        <div class="booking-details">

                            <!-- Waktu mulai penyewaan. -->
                            <div class="booking-detail">
                                <span>Waktu Mulai</span>

                                <strong>
                                    {{ \Carbon\Carbon::parse($b->waktu_mulai)->format('d/m/Y H:i') }}
                                </strong>
                            </div>

                            <!-- Durasi penyewaan. -->
                            <div class="booking-detail">
                                <span>Durasi Sewa</span>

                                <strong>
                                    {{ $b->durasi }} jam
                                </strong>
                            </div>

                            <!-- Harga sewa setiap jam. -->
                            <div class="booking-detail">
                                <span>Harga per Jam</span>

                                <strong>
                                    Rp{{ number_format($b->harga_per_jam, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                    </div>


                    <!-- ==================================
                         RINCIAN PEMBAYARAN
                         ================================== -->

                    <div class="booking-section booking-payment">

                        <h4>Rincian Pembayaran</h4>

                        <!-- Total harga sebelum diskon. -->
                        <div class="booking-detail">
                            <span>Total Harga</span>

                            <span>
                                Rp{{ number_format($b->total_harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Nominal potongan harga. -->
                        <div class="booking-detail">
                            <span>Diskon</span>

                            <strong class="discount-text">
                                -Rp{{ number_format($b->diskon, 0, ',', '.') }}
                            </strong>
                        </div>

                        <!-- Total pembayaran setelah diskon. -->
                        <div class="booking-total">
                            <strong>Total Bayar</strong>

                            <strong class="total-price">
                                Rp{{ number_format($b->total_bayar, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>


                    <!-- ==================================
                         INFORMASI STATUS PESANAN
                         ================================== -->

                    <div class="booking-status-info">

                        <!-- Pesanan masih menunggu konfirmasi. -->
                        @if ($b->status === 'dipesan')

                            <p>
                                Pesanan Anda sedang menunggu konfirmasi Admin.
                            </p>

                        <!-- Pesanan sudah diterima Admin. -->
                        @elseif ($b->status === 'diterima')

                            <p>
                                Pesanan Anda telah diterima oleh Admin.
                            </p>

                        <!-- Pesanan ditolak Admin. -->
                        @elseif ($b->status === 'ditolak')

                            <p>
                                Pesanan Anda ditolak oleh Admin.
                            </p>

                            <!-- Menampilkan alasan penolakan dari Admin. -->
                            <div class="booking-rejection-reason">

                                <strong>Alasan Penolakan</strong>

                                <p>
                                    {{ $b->alasan_penolakan ?? 'Admin tidak memberikan alasan penolakan.' }}
                                </p>

                            </div>

                        @endif

                    </div>

                </article>

            <!-- Jika pelanggan belum memiliki pesanan. -->
            @empty

                <div class="booking-empty">

                    <h3>Belum Ada Pesanan</h3>

                    <p>
                        Anda belum memiliki riwayat pemesanan komputer.
                        Silakan lakukan pemesanan untuk mulai menggunakan
                        layanan WarnetKu.
                    </p>

                </div>

            @endforelse

        </div>


        <!-- ==========================================
             TOMBOL PEMESANAN BARU
             ========================================== -->

        <div class="booking-actions">

            <!-- Mengarahkan pelanggan ke halaman pemesanan. -->
            <a href="{{ route('booking.create') }}" class="btn-primary">
                + Pesan Komputer
            </a>

        </div>

    </main>


    <!-- ==========================================
         FOOTER
         ========================================== -->

    <footer class="footer">
        &copy; {{ date('Y') }} WarnetKu. All Rights Reserved.
    </footer>

</body>

</html>