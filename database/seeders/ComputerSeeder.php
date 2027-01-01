<?php

namespace Database\Seeders;

use App\Models\Computer;
use Illuminate\Database\Seeder;

class ComputerSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 5 data komputer awal.
        for ($i = 1; $i <= 5; $i++) {

            // Membuat komputer jika namanya belum tersedia.
            // Mencegah duplikasi data saat seeder dijalankan ulang.
            Computer::firstOrCreate(
                ['nama' => "PC $i"],
                [
                    'spesifikasi' => 'Intel Core i5, RAM 16 GB, GTX 1650',
                    'harga_per_jam' => 5000,
                    'status' => 'tersedia',
                ]
            );
        }
    }
}