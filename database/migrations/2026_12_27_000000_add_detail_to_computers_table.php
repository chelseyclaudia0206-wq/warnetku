<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            $table->string('nama', 50)->unique();
            $table->string('spesifikasi')->default('');
            $table->unsignedInteger('harga_per_jam')->default(0);
            $table->enum('status', ['tersedia', 'digunakan'])->default('tersedia');
        });
    }

    public function down(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            $table->dropUnique(['nama']);
            $table->dropColumn(['nama', 'spesifikasi', 'harga_per_jam', 'status']);
        });
    }
};
