<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alat_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')
                  ->constrained('alat') // relasi ke tabel alat
                  ->onDelete('cascade'); // kalau alat dihapus, item ikut terhapus
            $table->string('kode_barang')->unique(); // kode unik per unit
            $table->enum('status', ['tersedia','dipinjam','rusak'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_items');
    }
};

