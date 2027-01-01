<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom nama dan harga_per_jam sudah ditambahkan
        // oleh migration komputer pertama.
        // Tidak perlu menambahkan kolom yang sama.
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena migration ini
        // tidak melakukan perubahan struktur tabel.
    }
};