<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kosakatas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained('materis')->onDelete('cascade');
            $table->string('kata_bali');
            $table->string('arti_indonesia');
            $table->text('contoh_kalimat')->nullable();
            $table->text('contoh_terjemahan')->nullable();
            $table->string('icon')->default('📖');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kosakatas');
    }
};