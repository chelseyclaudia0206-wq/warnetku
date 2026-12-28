<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Komputer - WarnetKu</title>
    <link rel="stylesheet" href="{{ asset('css/warnetku.css') }}">
</head>
<body>
    <div class="navbar">
        <h2>Warnet<span class="brand-accent">Ku</span> | Pesan Komputer</h2>
        <a href="{{ route('pelanggan.dashboard') }}">Kembali</a>
    </div>

    <div class="container" style="max-width: 600px;">
        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <p>Diskon: 3-4 jam 10%, 5 jam ke atas 20%.</p>

        <form action="{{ route('booking.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="computer_id">Komputer</label>
                <select name="computer_id" id="computer_id" class="form-control" required>
                    @foreach ($computers as $c)
                        <option value="{{ $c->id }}" @selected(old('computer_id') == $c->id)>
                            {{ $c->nama }} - Rp{{ number_format($c->harga_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="waktu_mulai">Waktu mulai</label>
                <input type="datetime-local" name="waktu_mulai" id="waktu_mulai"
                       class="form-control" value="{{ old('waktu_mulai') }}" required>
            </div>

            <div class="form-group">
                <label for="durasi">Durasi (jam)</label>
                <input type="number" name="durasi" id="durasi" min="1" max="12"
                       class="form-control" value="{{ old('durasi', 1) }}" required>
            </div>

            <button type="submit" class="btn-primary">Pesan Sekarang</button>
        </form>
    </div>
</body>
</html>