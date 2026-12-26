<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - WarnetKu</title>

    <style>
        /* Mengatur tampilan dasar seluruh halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Background utama */
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #101827, #253b67);
            padding: 20px;
        }

        /* Kotak utama form */
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.3);
        }

        /* Nama website */
        .brand {
            text-align: center;
            color: #2563eb;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        /* Deskripsi halaman */
        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* Label input */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #334155;
        }

        /* Kotak input */
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        /* Efek ketika input dipilih */
        .form-group input:focus {
            outline: none;
            border-color: #2563eb;
        }

        /* Tombol utama */
        .btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        /* Pesan kesalahan */
        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        /* Pesan berhasil */
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        /* Link bagian bawah */
        .footer {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #64748b;
        }

        .footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- Tempat menampilkan isi halaman login atau registrasi -->
    <div class="auth-card">

        <!-- Nama aplikasi WarnetKu -->
        <div class="brand">WarnetKu</div>

        <!-- Deskripsi singkat aplikasi -->
        <p class="subtitle">
            Sistem Pemesanan Komputer Warnet
        </p>

        <!-- Menampilkan pesan berhasil -->
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Menampilkan pesan kesalahan -->
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Isi halaman akan dimasukkan di sini -->
        @yield('content')

    </div>

</body>
</html>