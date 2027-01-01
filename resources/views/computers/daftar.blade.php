@extends('layouts.app')
@section('title', 'Daftar Komputer')

@section('content')
    <h1>Daftar Komputer</h1>
    <div class="menu">
        @forelse ($computers as $computer)
            <div class="card">
                <h3>{{ $computer->nama }}</h3>
                <p>{{ $computer->spesifikasi }}</p>
                <p>Rp{{ number_format($computer->harga_per_jam, 0, ',', '.') }} per jam</p>
                <span class="badge {{ $computer->status }}">{{ ucfirst($computer->status) }}</span>
            </div>
        @empty
            <p>Belum ada komputer yang terdaftar.</p>
        @endforelse
    </div>
@endsection
