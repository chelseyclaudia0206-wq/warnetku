<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Menentukan kolom yang boleh diisi secara mass assignment.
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
        'alasan_penolakan',
    ];

    // Relasi pemesanan dengan komputer.
    // Satu pemesanan hanya memiliki satu komputer.
    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }

    // Relasi pemesanan dengan pelanggan.
    // Satu pemesanan dimiliki oleh satu pengguna.
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}