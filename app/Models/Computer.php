<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    protected $fillable = ['nama', 'spesifikasi', 'harga_per_jam', 'status'];
}
