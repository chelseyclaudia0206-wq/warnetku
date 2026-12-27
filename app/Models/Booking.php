<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'computer_id', 'waktu_mulai', 'durasi',
        'harga_per_jam', 'total_harga', 'diskon', 'total_bayar', 'status',
    ];

    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }
}