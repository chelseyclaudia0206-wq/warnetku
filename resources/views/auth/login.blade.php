@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<!-- Judul halaman login -->
<h2 style="text-align:center; margin-bottom:10px;">
    Selamat Datang!
</h2>

<p style="text-align:center; color:#64748b; margin-bottom:25px;">
    Silakan login ke akun WarnetKu kamu.
</p>

<!-- Form login pengguna -->
<form action="{{ route('login.process') }}" method="POST">

    <!-- Token keamanan Laravel -->
    @csrf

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
            placeholder="Masukkan password"
            required
        >
    </div>

    <!-- Tombol login -->
    <button type="submit" class="btn">
        Login
    </button>

</form>

<!-- Link menuju halaman registrasi -->
<div class="footer">
    Belum punya akun?
    <a href="{{ route('register') }}">Daftar sekarang</a>
</div>

@endsection