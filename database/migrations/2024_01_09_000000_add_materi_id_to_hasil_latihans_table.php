<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_latihans', function (Blueprint $table) {
            // Kosong (null) = latihan semua materi dari dashboard. Terisi = latihan satu materi.
            $table->foreignId('materi_id')->nullable()->after('siswa_id')->constrained('materis')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('hasil_latihans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('materi_id');
        });
    }
};