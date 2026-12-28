@extends('layouts.app')
@section('title', 'Kelola Komputer')

@section('content')
    <h1>Kelola Komputer</h1>
    <a href="{{ route('computers.create') }}" class="btn-primary">Tambah komputer</a>

    <div class="table-wrap">
        <table class="tabel">
            <tr><th>Nama</th><th>Spesifikasi</th><th>Harga/jam</th><th>Status</th><th>Aksi</th></tr>
            @forelse ($computers as $computer)
                <tr>
                    <td>{{ $computer->nama }}</td>
                    <td>{{ $computer->spesifikasi }}</td>
                    <td>Rp{{ number_format($computer->harga_per_jam, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $computer->status }}">{{ ucfirst($computer->status) }}</span></td>
                    <td class="aksi">
                        <form method="POST" action="{{ route('computers.status', $computer) }}">
                            @csrf @method('PATCH')
                            <button class="btn-kecil">Ubah status</button>
                        </form>
                        <a class="btn-kecil" href="{{ route('computers.edit', $computer) }}">Edit</a>
                        <form method="POST" action="{{ route('computers.destroy', $computer) }}"
                              onsubmit="return confirm('Hapus komputer ini?')">
                            @csrf @method('DELETE')
                            <button class="btn-kecil hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada komputer. Klik "Tambah komputer".</td></tr>
            @endforelse
        </table>
    </div>
@endsection
