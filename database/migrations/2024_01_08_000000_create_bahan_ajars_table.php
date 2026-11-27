<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_ajars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained('materis')->cascadeOnDelete();
            $table->string('judul');
            $table->string('path');          // lokasi file di storage
            $table->string('nama_asli');     // nama file saat diunggah guru
            $table->string('ekstensi', 10);
            $table->unsignedBigInteger('ukuran')->default(0); // dalam byte
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_ajars');
    }
};