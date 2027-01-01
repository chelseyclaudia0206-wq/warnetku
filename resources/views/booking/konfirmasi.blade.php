<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Pesanan - WarnetKu</title>

    <!-- Menghubungkan halaman dengan CSS utama WarnetKu -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- Navbar halaman konfirmasi -->
    <div class="navbar">
        <h2>Warnet<span class="brand-accent">Ku</span> | Konfirmasi Pesanan</h2>

        <!-- Kembali ke dashboard pelanggan -->
        <a href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
    </div>

    <!-- Konten utama halaman konfirmasi -->
    <div class="container" style="max-width: 650px;">

        <div class="card form-card">

            <h2>Konfirmasi Pemesanan</h2>

            <p>
                Periksa kembali informasi komputer dan biaya
                penyewaan sebelum melakukan konfirmasi.
            </p>

            <!-- Menampilkan informasi komputer yang dipilih -->
            <div class="form-group">
                <label>Nama Komputer</label>

                <div class="form-control">
                    {{ $komputer->nama }}
                </div>
            </div>

            <!-- Menampilkan spesifikasi komputer -->
            <div class="form-group">
                <label>Spesifikasi Komputer</label>

                <div class="form-control">
                    {{ $komputer->spesifikasi }}
                </div>
            </div>

            <!-- Menampilkan harga sewa setiap jam -->
            <div class="form-group">
                <label>Harga per Jam</label>

                <div class="form-control">
                    Rp{{ number_format($rincian['harga_per_jam'], 0, ',', '.') }}
                </div>
            </div>

            <!-- Menampilkan waktu mulai penyewaan -->
            <div class="form-group">
                <label>Waktu Mulai</label>

                <div class="form-control">
                    {{ \Carbon\Carbon::parse($data['waktu_mulai'], 'Asia/Jakarta')->format('d/m/Y H:i') }}
                </div>
            </div>

            <!-- Menampilkan durasi penyewaan -->
            <div class="form-group">
                <label>Durasi Penyewaan</label>

                <div class="form-control">
                    {{ $data['durasi'] }} jam
                </div>
            </div>

            <hr style="border: 1px solid var(--border); margin: 25px 0;">

            <!-- Bagian rincian pembayaran -->
            <h3>Rincian Pembayaran</h3>

            <div class="price-detail">

                <!-- Menampilkan total harga sebelum diskon -->
                <div class="price-row">
                    <span>Total Harga</span>

                    <strong>
                        Rp{{ number_format($rincian['total_harga'], 0, ',', '.') }}
                    </strong>
                </div>

                <!-- Menampilkan persentase diskon -->
                <div class="price-row">
                    <span>
                        Diskon ({{ $rincian['persen_diskon'] }}%)
                    </span>

                    <strong class="discount-text">
                        -Rp{{ number_format($rincian['diskon'], 0, ',', '.') }}
                    </strong>
                </div>

                <hr style="border: 1px solid var(--border);">

                <!-- Menampilkan total pembayaran setelah diskon -->
                <div class="price-row total-row">
                    <strong>Total Bayar</strong>

                    <strong class="total-price">
                        Rp{{ number_format($rincian['total_bayar'], 0, ',', '.') }}
                    </strong>
                </div>

            </div>

            <!-- Informasi bahwa pesanan belum disimpan -->
            <div class="alert-success" style="margin-top: 20px;">
                Silakan periksa kembali pesanan Anda.
                Pesanan belum disimpan ke database.
            </div>

            <!-- Form untuk mengirim data setelah pelanggan menyetujui pesanan -->
            <form action="{{ route('booking.store') }}" method="POST">

                <!-- Token keamanan untuk mencegah CSRF -->
                @csrf

                <!-- Mengirim ID komputer yang dipilih -->
                <input
                    type="hidden"
                    name="computer_id"
                    value="{{ $komputer->id }}"
                >

                <!-- Mengirim waktu mulai penyewaan -->
                <input
                    type="hidden"
                    name="waktu_mulai"
                    value="{{ $data['waktu_mulai'] }}"
                >

                <!-- Mengirim durasi penyewaan -->
                <input
                    type="hidden"
                    name="durasi"
                    value="{{ $data['durasi'] }}"
                >

                <!-- Tombol aksi konfirmasi dan kembali -->
                <div class="form-actions">

                    <!-- Mengirim data pemesanan untuk disimpan -->
                    <button type="submit" class="btn-primary">
                        Konfirmasi Pesanan
                    </button>

                    <!-- Kembali ke form jika pelanggan ingin mengubah pesanan -->
                    <a href="{{ route('booking.create') }}" class="btn-secondary">
                        Ubah Pesanan
                    </a>

                </div>

            </form>

        </div>

    </div>

    <!-- Footer halaman -->
    <footer class="footer">
        &copy; {{ date('Y') }} WarnetKu. All Rights Reserved.
    </footer>

</body>
</html>