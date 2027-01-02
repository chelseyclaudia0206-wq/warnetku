<?php

namespace Database\Seeders;

use App\Models\Computer;
use Illuminate\Database\Seeder;

class ComputerSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, spesifikasi, harga per jam]
        $daftar = [
            ['PC 1', 'Intel Core i5, RAM 16 GB, GTX 1650', 5000],
            ['PC 2', 'Intel Core i5, RAM 16 GB, GTX 1650', 5000],
            ['PC 3', 'Intel Core i5, RAM 16 GB, GTX 1650', 5000],
            ['PC 4', 'Intel Core i5, RAM 16 GB, GTX 1650', 5000],
            ['PC 5', 'Intel Core i5, RAM 16 GB, GTX 1650', 5000],
            ['PC 6', 'Intel Core i7, RAM 16 GB, RTX 3060', 7000],
            ['PC 7', 'Intel Core i7, RAM 16 GB, RTX 3060', 7000],
            ['PC 8', 'Intel Core i7, RAM 32 GB, RTX 4060', 10000],
            ['PC 9', 'Intel Core i7, RAM 32 GB, RTX 4060', 10000],
        ];

        foreach ($daftar as [$nama, $spesifikasi, $harga]) {
            // Komputer yang sudah ada tidak dibuat dobel.
            Computer::firstOrCreate(
                ['nama' => $nama],
                [
                    'spesifikasi' => $spesifikasi,
                    'harga_per_jam' => $harga,
                    'status' => 'tersedia',
                ]
            );
        }
    }
}