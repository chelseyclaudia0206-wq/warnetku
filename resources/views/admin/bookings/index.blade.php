<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pemesanan - WarnetKu</title>

    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">

        <h2>Warnet<span class="brand-accent">Ku</span> | Kelola Pemesanan</h2>

        <a href="{{ route('admin.dashboard') }}">
            Kembali ke Dashboard
        </a>

    </div>


    <!-- KONTEN UTAMA -->
    <div class="container">

        <h1>Daftar Pemesanan Pelanggan</h1>

        <p>Kelola seluruh pemesanan komputer yang dilakukan pelanggan.</p>


        <!-- NOTIFIKASI BERHASIL -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif


        <!-- NOTIFIKASI KESALAHAN -->
        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


        <!-- TABEL PEMESANAN -->
        <div class="table-wrap">

            <table class="tabel">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Komputer</th>
                        <th>Waktu Mulai</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Diskon</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Alasan Penolakan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($bookings as $b)

                        <tr>

                            <!-- NOMOR URUT -->
                            <td>{{ $loop->iteration }}</td>


                            <!-- DATA PELANGGAN -->
                            <td>
                                {{ $b->user->name ?? 'Pelanggan tidak tersedia' }}
                                <br>
                                <small>{{ $b->user->email ?? '-' }}</small>
                            </td>


                            <!-- DATA KOMPUTER -->
                            <td>
                                {{ $b->computer->nama ?? 'Komputer tidak tersedia' }}
                            </td>


                            <!-- WAKTU MULAI -->
                            <td>
                                {{ \Carbon\Carbon::parse($b->waktu_mulai)->format('d/m/Y H:i') }}
                            </td>


                            <!-- DURASI SEWA -->
                            <td>{{ $b->durasi }} jam</td>


                            <!-- HARGA SEBELUM DISKON -->
                            <td>
                                Rp{{ number_format($b->total_harga, 0, ',', '.') }}
                            </td>


                            <!-- NOMINAL DISKON -->
                            <td>
                                Rp{{ number_format($b->diskon, 0, ',', '.') }}
                            </td>


                            <!-- TOTAL PEMBAYARAN -->
                            <td>
                                <strong>
                                    Rp{{ number_format($b->total_bayar, 0, ',', '.') }}
                                </strong>
                            </td>


                            <!-- STATUS PESANAN -->
                            <td>
                                <span class="badge {{ $b->status }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>


                            <!-- ALASAN PENOLAKAN -->
                            <td>
                                @if ($b->status === 'ditolak')
                                    {{ $b->alasan_penolakan ?? 'Tidak ada alasan' }}
                                @else
                                    -
                                @endif
                            </td>


                            <!-- AKSI ADMIN -->
                            <td>

                                <div class="aksi">

                                    @if ($b->status === 'dipesan')

                                        <!-- FORM MENERIMA PESANAN -->
                                        <form
                                            action="{{ route('admin.bookings.status', $b) }}"
                                            method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="diterima">

                                            <button
                                                type="submit"
                                                class="btn-kecil terima">

                                                Terima

                                            </button>

                                        </form>


                                        <!-- POPUP PENOLAKAN -->
                                        <div class="reject-modal-wrapper">

                                            <!-- Kontrol buka dan tutup popup -->
                                            <input
                                                type="checkbox"
                                                id="reject-{{ $b->id }}"
                                                class="reject-modal-toggle">


                                            <!-- Tombol membuka popup -->
                                            <label
                                                for="reject-{{ $b->id }}"
                                                class="btn-kecil hapus reject-modal-trigger">

                                                Tolak

                                            </label>


                                            <!-- Latar belakang popup -->
                                            <div class="reject-modal-overlay">

                                                <div class="reject-modal-box">

                                                    <!-- HEADER POPUP -->
                                                    <div class="reject-modal-header">

                                                        <div>
                                                            <h3>Tolak Pesanan</h3>

                                                            <p>
                                                                Pesanan #{{ $b->id }}
                                                                -
                                                                {{ $b->computer->nama ?? '-' }}
                                                            </p>
                                                        </div>

                                                        <!-- Tombol tutup -->
                                                        <label
                                                            for="reject-{{ $b->id }}"
                                                            class="reject-modal-close">

                                                            &times;

                                                        </label>

                                                    </div>


                                                    <!-- FORM PENOLAKAN -->
                                                    <form
                                                        action="{{ route('admin.bookings.status', $b) }}"
                                                        method="POST">

                                                        @csrf
                                                        @method('PATCH')

                                                        <input
                                                            type="hidden"
                                                            name="status"
                                                            value="ditolak">


                                                        <!-- INPUT ALASAN -->
                                                        <div class="reject-form-group">

                                                            <label for="alasan-{{ $b->id }}">
                                                                Alasan Penolakan
                                                            </label>

                                                            <textarea
                                                                name="alasan_penolakan"
                                                                id="alasan-{{ $b->id }}"
                                                                rows="4"
                                                                maxlength="1000"
                                                                placeholder="Contoh: Komputer sedang dalam perbaikan."
                                                                required
                                                            ></textarea>

                                                            <small>
                                                                Maksimal 1000 karakter.
                                                            </small>

                                                        </div>


                                                        <!-- TOMBOL POPUP -->
                                                        <div class="reject-modal-actions">

                                                            <label
                                                                for="reject-{{ $b->id }}"
                                                                class="reject-btn-cancel">

                                                                Batal

                                                            </label>

                                                            <button
                                                                type="submit"
                                                                class="reject-btn-confirm">

                                                                Tolak Pesanan

                                                            </button>

                                                        </div>

                                                    </form>

                                                </div>

                                            </div>

                                        </div>

                                    @else

                                        <span>-</span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" style="text-align: center;">
                                Belum ada pemesanan dari pelanggan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} WarnetKu.
        All Rights Reserved.
    </footer>

</body>
</html>