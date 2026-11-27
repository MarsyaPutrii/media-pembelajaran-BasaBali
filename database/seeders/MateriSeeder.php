<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $materis = [
            [
                'slug' => 'alus-singgih',
                'nama' => 'Basa Alus Singgih',
                'deskripsi' => 'Kata-kata halus untuk menghormati lawan bicara.',
                'emoji' => '🙏',
                'urutan' => 1,
            ],
            [
                'slug' => 'alus-sor',
                'nama' => 'Basa Alus Sor',
                'deskripsi' => 'Kata-kata halus untuk merendahkan diri sendiri.',
                'emoji' => '🌾',
                'urutan' => 2,
            ],
            [
                'slug' => 'madya',
                'nama' => 'Basa Madya',
                'deskripsi' => 'Tingkatan bahasa sehari-hari yang umum digunakan.',
                'emoji' => '🌤️',
                'urutan' => 3,
            ],
            [
                'slug' => 'kasar',
                'nama' => 'Basa Kasar / Andap',
                'deskripsi' => 'Bahasa santai untuk percakapan sesama teman sebaya.',
                'emoji' => '💬',
                'urutan' => 4,
            ],
        ];

        foreach ($materis as $materi) {
            Materi::create($materi);
        }
    }
}