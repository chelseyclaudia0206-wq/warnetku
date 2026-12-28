<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - WarnetKu</title>
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>
<body>
    <div class="navbar">
        <h2>Warnet<span class="brand-accent">Ku</span></h2>
        <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'pelanggan.dashboard') }}">Kembali ke dashboard</a>
    </div>
    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
