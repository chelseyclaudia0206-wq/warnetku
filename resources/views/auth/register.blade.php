@extends('layouts.auth')

@section('title', 'Registrasi')

@section('content')

<!-- Judul halaman registrasi -->
<h2 style="text-align:center; margin-bottom:10px;">
    Buat Akun Baru
</h2>

<p style="text-align:center; color:#64748b; margin-bottom:25px;">
    Daftar sebagai pelanggan WarnetKu.
</p>

<!-- Form registrasi pelanggan -->
<form action="{{ route('register.store') }}" method="POST">

    <!-- Token keamanan Laravel -->
    @csrf

    <!-- Input nama lengkap -->
    <div class="form-group">
        <label for="name">Nama Lengkap</label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Masukkan nama lengkap"
            value="{{ old('name') }}"
            required
        >
    </div>

    <!-- Input email -->
    <div class="form-group">
        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Masukkan email"
            value="{{ old('email') }}"
            required
        >
    </div>

    <!-- Input password -->
    <div class="form-group">
        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Minimal 8 karakter"
            minlength="8"
            required
        >
    </div>

    <!-- Konfirmasi password -->
    <div class="form-group">
        <label for="password_confirmation">
            Konfirmasi Password
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Masukkan ulang password"
            required
        >
    </div>

    <!-- Tombol daftar -->
    <button type="submit" class="btn">
        Daftar Sekarang
    </button>

</form>

<!-- Link menuju halaman login -->
<div class="footer">
    Sudah punya akun?
    <a href="{{ route('login') }}">Login di sini</a>
</div>

@endsection