<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesan Komputer - WarnetKu</title>

    <!-- Menghubungkan halaman dengan CSS utama WarnetKu -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- Navbar halaman pemesanan -->
    <div class="navbar">
        <h2>Warnet<span class="brand-accent">Ku</span> | Pesan Komputer</h2>

        <!-- Tombol kembali ke dashboard pelanggan -->
        <a href="{{ route('pelanggan.dashboard') }}">Kembali</a>
    </div>

    <!-- Konten utama halaman pemesanan -->
    <div class="container" style="max-width: 600px;">

        <!-- Menampilkan pesan kesalahan jika validasi gagal -->
        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Informasi ketentuan diskon -->
        <div class="card form-card">
            <h2>Form Pemesanan Komputer</h2>

            <p>
                Nikmati diskon penyewaan komputer:
            </p>

            <p>
                <strong>3–4 jam:</strong> Diskon 10%
            </p>

            <p>
                <strong>5–12 jam:</strong> Diskon 20%
            </p>

            <!-- Form mengirim data ke fungsi hitung()
                 untuk menghitung harga sebelum konfirmasi -->
            <form action="{{ route('booking.hitung') }}" method="POST">

                <!-- Token keamanan Laravel -->
                @csrf

                <!-- Pilihan komputer yang akan disewa -->
                <div class="form-group">
                    <label for="computer_id">Pilih Komputer</label>

                    <select
                        name="computer_id"
                        id="computer_id"
                        class="form-control"
                        required
                    >
                        <option value="">-- Pilih Komputer --</option>

                        @foreach ($computers as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(old('computer_id') == $c->id)
                            >
                                {{ $c->nama }} - {{ $c->spesifikasi }} -
                                Rp{{ number_format($c->harga_per_jam, 0, ',', '.') }}/jam
                                ({{ ucfirst($c->status) }})
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Input tanggal dan waktu mulai penyewaan -->
                <div class="form-group">
                    <label for="waktu_mulai">Waktu Mulai</label>

                    <input
                        type="datetime-local"
                        name="waktu_mulai"
                        id="waktu_mulai"
                        class="form-control"
                        value="{{ old('waktu_mulai') }}"
                        min="{{ now('Asia/Jakarta')->addMinute()->format('Y-m-d\TH:i') }}"
                        required
                    >
                </div>

                <!-- Input durasi penyewaan dalam satuan jam -->
                <div class="form-group">
                    <label for="durasi">Durasi Penyewaan (Jam)</label>

                    <input
                        type="number"
                        name="durasi"
                        id="durasi"
                        class="form-control"
                        min="1"
                        max="12"
                        value="{{ old('durasi', 1) }}"
                        required
                    >

                    <small style="color: var(--text-secondary);">
                        Durasi minimal 1 jam dan maksimal 12 jam.
                    </small>
                </div>

                <!-- Tombol untuk menghitung harga dan diskon -->
                <button type="submit" class="btn-primary">
                    Hitung Harga dan Lanjutkan
                </button>

            </form>
        </div>

    </div>

    <!-- Footer halaman -->
    <footer class="footer">
        &copy; {{ date('Y') }} WarnetKu. All Rights Reserved.
    </footer>

</body>
</html>