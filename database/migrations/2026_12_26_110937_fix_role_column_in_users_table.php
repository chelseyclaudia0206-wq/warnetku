<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom role pada tabel users
    public function up(): void
    {
        // Memastikan kolom role belum tersedia
        if (!Schema::hasColumn('users', 'role')) {

            Schema::table('users', function (Blueprint $table) {

                // Role digunakan untuk membedakan
                // akun admin dan pelanggan
                $table->enum('role', ['admin', 'pelanggan'])
                      ->default('pelanggan')
                      ->after('password');
            });
        }
    }

    // Menghapus kolom role jika migration dibatalkan
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};