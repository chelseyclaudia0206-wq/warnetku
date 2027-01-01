<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom alasan_penolakan
     * ke tabel bookings.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            // Menyimpan alasan ketika Admin menolak pesanan.
            // Nullable berarti boleh kosong jika pesanan diterima.
            $table->text('alasan_penolakan')->nullable();

        });
    }

    /**
     * Menghapus kolom alasan_penolakan
     * jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn('alasan_penolakan');

        });
    }
};