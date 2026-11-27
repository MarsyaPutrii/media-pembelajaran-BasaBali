<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('materi_id')->constrained('materis')->onDelete('cascade');
            $table->enum('status', ['belum', 'proses', 'selesai'])->default('belum');
            $table->integer('nilai')->nullable();
            $table->timestamps();

            // Satu siswa hanya boleh punya satu baris progres per materi
            $table->unique(['siswa_id', 'materi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres');
    }
};