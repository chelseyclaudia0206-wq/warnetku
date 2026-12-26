<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil password admin dari file .env
        $password = env('ADMIN_PASSWORD');

        // Memastikan password admin sudah diatur
        if (empty($password)) {
            $this->command->error('Password admin belum diatur!');
            return;
        }

        // Mengecek apakah akun admin sudah tersedia
        $admin = User::where('email', 'admin@warnetku.test')->first();

        // Membuat akun jika admin belum tersedia
        if ($admin == null) {

            $admin = new User();

            $admin->name = 'Admin WarnetKu';
            $admin->email = 'admin@warnetku.test';

            // Mengamankan password menggunakan hashing
            $admin->password = Hash::make($password);

            // Menentukan role sebagai admin
            $admin->role = 'admin';

            // Menyimpan akun ke database
            $admin->save();
        }
    }
}