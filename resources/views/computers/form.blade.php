@extends('layouts.app')

@section('title', $computer->exists ? 'Edit Komputer' : 'Tambah Komputer')

@section('content')

    <div class="card form-card">

        {{-- Judul halaman menyesuaikan tambah atau edit --}}
        <h2>{{ $computer->exists ? 'Edit Komputer' : 'Tambah Komputer' }}</h2>

        {{-- Menampilkan pesan kesalahan validasi --}}
        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Form tambah dan edit komputer --}}
        <form method="POST" action="{{ $computer->exists ? route('computers.update', $computer) : route('computers.store') }}">

            @csrf

            {{-- Menggunakan metode PUT ketika mengedit --}}
            @if ($computer->exists)
                @method('PUT')
            @endif

            {{-- Input nama komputer --}}
            <div class="form-group">
                <label for="nama">Nama komputer</label>
                <input
                    class="form-control"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $computer->nama) }}"
                    placeholder="PC-01"
                    required
                >
            </div>

            {{-- Input spesifikasi komputer --}}
            <div class="form-group">
                <label for="spesifikasi">Spesifikasi</label>
                <input
                    class="form-control"
                    id="spesifikasi"
                    name="spesifikasi"
                    value="{{ old('spesifikasi', $computer->spesifikasi) }}"
                    placeholder="Core i5, RAM 16 GB, GTX 1660"
                    required
                >
            </div>

            {{-- Input harga sewa per jam --}}
            <div class="form-group">
                <label for="harga">Harga per jam (Rp)</label>
                <input
                    class="form-control"
                    id="harga"
                    type="number"
                    min="0"
                    name="harga_per_jam"
                    value="{{ old('harga_per_jam', $computer->harga_per_jam) }}"
                    required
                >
            </div>

            {{-- Pilihan status komputer --}}
            <div class="form-group">
                <label for="status">Status</label>

                <select class="form-control" id="status" name="status">
                    @foreach (['tersedia', 'digunakan'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $computer->status) === $s)>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Simpan dan Batal --}}
            <div class="computer-form-actions">

                <button type="submit" class="btn-primary">
                    Simpan
                </button>

                <a href="{{ route('computers.index') }}" class="btn-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection