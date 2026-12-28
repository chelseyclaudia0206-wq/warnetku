<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - WarnetKu</title>
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>
<body>
    <div class="navbar">
        <h2>Warnet<span class="brand-accent">Ku</span> | Pesanan Saya</h2>
        <a href="{{ route('pelanggan.dashboard') }}">Kembali</a>
    </div>

    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="menu">
            @forelse ($bookings as $b)
                <div class="card">
                    <h3>{{ $b->computer->nama }}</h3>
                    <p>
                        Mulai: {{ \Carbon\Carbon::parse($b->waktu_mulai)->format('d/m/Y H:i') }}<br>
                        Durasi: {{ $b->durasi }} jam<br>
                        Harga: Rp{{ number_format($b->total_harga, 0, ',', '.') }}<br>
                        Diskon: Rp{{ number_format($b->diskon, 0, ',', '.') }}<br>
                        <strong>Total: Rp{{ number_format($b->total_bayar, 0, ',', '.') }}</strong>
                    </p>
                    <span class="status">{{ ucfirst($b->status) }}</span>
                </div>
            @empty
                <p>Belum ada pesanan.</p>
            @endforelse
        </div>

        <p><a href="{{ route('booking.create') }}">+ Pesan komputer</a></p>
    </div>
</body>
</html>