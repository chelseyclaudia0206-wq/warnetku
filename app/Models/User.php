<?php

namespace App\Models;

// Mengimpor UserFactory untuk kebutuhan pembuatan data pengujian.
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Menentukan kolom yang boleh diisi secara mass assignment.
// Kolom role sengaja tidak dimasukkan agar pelanggan tidak bisa
// mengubah dirinya menjadi Admin melalui form registrasi.
#[Fillable(['name', 'email', 'password'])]

// Menyembunyikan password dan remember_token
// agar tidak ikut ditampilkan saat data User diubah menjadi JSON.
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mengatur tipe data beberapa kolom.
     *
     * Password akan di-hash secara otomatis oleh Laravel.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Memeriksa apakah pengguna memiliki role Admin.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Memeriksa apakah pengguna memiliki role Pelanggan.
     *
     * @return bool
     */
    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }
}