<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Judul halaman sesuai halaman yang dibuka -->
    <title>@yield('title') - WarnetKu</title>

    <!-- Menghubungkan CSS utama WarnetKu -->
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>

<body class="auth-page">

    <!-- Kotak utama login dan registrasi -->
    <div class="auth-card">

        <!-- Nama website WarnetKu -->
        <div class="brand">
            Warnet<span class="brand-accent">Ku</span>
        </div>

        <!-- Deskripsi singkat website -->
        <p class="subtitle">
            Sistem Pemesanan Komputer Warnet
        </p>

        <!-- Menampilkan pesan jika proses berhasil -->
        @if (session('success'))

            <div class="alert-success">
                {{ session('success') }}
            </div>

        @endif

        <!-- Menampilkan pesan jika terjadi kesalahan -->
        @if ($errors->any())

            <div class="alert-danger">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        <!-- Menampilkan isi halaman login atau registrasi -->
        @yield('content')

    </div>

</body>
</html>