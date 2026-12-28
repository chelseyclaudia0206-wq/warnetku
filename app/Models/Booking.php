<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Atribut yang boleh diisi melalui mass assignment
    protected $fillable = [
        'user_id',
        'computer_id',
        'waktu_mulai',
        'durasi',
        'harga_per_jam',
        'total_harga',
        'diskon',
        'total_bayar',
        'status',
    ];

    // Relasi pemesanan dengan komputer
    // Setiap pemesanan memiliki satu komputer
    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }

    // Relasi pemesanan dengan pengguna
    // Setiap pemesanan dimiliki oleh satu pelanggan
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}