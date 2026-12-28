<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained();
            $table->foreignId('computer_id')->constrained();
            $table->dateTime('waktu_mulai');
            $table->unsignedTinyInteger('durasi');
            $table->unsignedInteger('harga_per_jam');
            $table->unsignedInteger('total_harga');
            $table->unsignedInteger('diskon')->default(0);
            $table->unsignedInteger('total_bayar');
            $table->string('status', 20)->default('dipesan');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('computer_id');
            $table->dropColumn([
                'waktu_mulai', 'durasi', 'harga_per_jam',
                'total_harga', 'diskon', 'total_bayar', 'status',
            ]);
        });
    }
};