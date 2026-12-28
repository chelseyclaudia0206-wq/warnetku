<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    // Menentukan atribut komputer yang boleh
    // diisi melalui mass assignment
    protected $fillable = [
        'nama',
        'spesifikasi',
        'harga_per_jam',
        'status'
    ];
}