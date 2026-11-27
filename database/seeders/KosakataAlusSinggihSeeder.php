<?php

namespace Database\Seeders;

use App\Models\Kosakata;
use App\Models\Materi;
use Illuminate\Database\Seeder;

class KosakataAlusSinggihSeeder extends Seeder
{
    public function run(): void
    {
        $materi = Materi::where('slug', 'alus-singgih')->first();

        if (!$materi) {
            return; // Pastikan MateriSeeder sudah dijalankan lebih dulu
        }

        $kosakatas = [
            [
                'kata_bali' => 'Seda',
                'arti_indonesia' => 'Meninggal',
                'icon' => '🙏',
                'urutan' => 1,
            ],
            [
                'kata_bali' => 'Mantuk',
                'arti_indonesia' => 'Pulang',
                'icon' => '🏠',
                'urutan' => 2,
            ],
            [
                'kata_bali' => 'Ngandika',
                'arti_indonesia' => 'Berbicara',
                'icon' => '🗣️',
                'urutan' => 3,
            ],
            [
                'kata_bali' => 'Ngaksi',
                'arti_indonesia' => 'Melihat',
                'icon' => '👀',
                'urutan' => 4,
            ],
            [
                'kata_bali' => 'Mireng',
                'arti_indonesia' => 'Mendengar',
                'icon' => '👂',
                'urutan' => 5,
            ],
            [
                'kata_bali' => 'Ida',
                'arti_indonesia' => 'Beliau',
                'icon' => '🫅',
                'urutan' => 6,
            ],
            [
                'kata_bali' => 'Wikan',
                'arti_indonesia' => 'Pandai',
                'icon' => '💡',
                'urutan' => 7,
            ],
            [
                'kata_bali' => 'Parab',
                'arti_indonesia' => 'Nama',
                'icon' => '🏷️',
                'urutan' => 8,
            ],
            [
                'kata_bali' => 'Titiang',
                'arti_indonesia' => 'Saya',
                'icon' => '🙋',
                'urutan' => 9,
            ],
            [
                'kata_bali' => 'Marayunan',
                'arti_indonesia' => 'Makan',
                'contoh_kalimat' => 'Ida Pedanda marayunan ring pawaregan.',
                'contoh_terjemahan' => 'Beliau Pedanda sedang makan di dapur.',
                'icon' => '🍽️',
                'urutan' => 10,
            ],
        ];

        foreach ($kosakatas as $kosakata) {
            Kosakata::create(array_merge($kosakata, [
                'materi_id' => $materi->id,
            ]));
        }
    }
}