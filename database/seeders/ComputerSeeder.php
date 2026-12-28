<?php

namespace Database\Seeders;

use App\Models\Computer;
use Illuminate\Database\Seeder;

class ComputerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Computer::firstOrCreate(
                ['nama' => "PC $i"],
                ['harga_per_jam' => 5000]
            );
        }
    }
}