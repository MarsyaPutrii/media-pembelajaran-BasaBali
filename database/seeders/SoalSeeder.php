<?php

namespace Database\Seeders;

use App\Models\Soal;
use Illuminate\Database\Seeder;

class SoalSeeder extends Seeder
{
    public function run(): void
    {
        // Format: [pertanyaan, opsi A, opsi B, opsi C, opsi D, jawaban (A/B/C/D), penjelasan (boleh null)]
        //
        // !!! DUA SOAL DI BAWAH HANYA CONTOH (dibuat dari daftar kosakata di aplikasi). !!!
        // Ganti dengan 10 soal pretest asli. Seeder ini aman dijalankan berulang.
        $soals = [
            [
                'ring Basa Alus Sor, kruna "pulang" inggih punika ...',
                'mantuk', 'budal', 'rauh', 'mamargi',
                'B',
                'Budal punika "pulang" ring Basa Alus Sor. Mantuk dipakai dalam Basa Alus Singgih.',
            ],
            [
                'Ring Basa Alus Madia, kruna "makan" inggih punika...',
                'marayunan', 'ngajeng', 'sirep', 'margi',
                'B',
                'Ngajeng punika "makan" ring Basa Alus Madia. Marayunan dipakai dalam Basa Alus Singgih.',
            ],
        ];

        foreach ($soals as $i => [$tanya, $a, $b, $c, $d, $jawaban, $penjelasan]) {
            Soal::updateOrCreate(
                ['urutan' => $i + 1],
                [
                    'pertanyaan' => $tanya,
                    'opsi_a' => $a,
                    'opsi_b' => $b,
                    'opsi_c' => $c,
                    'opsi_d' => $d,
                    'jawaban' => $jawaban,
                    'penjelasan' => $penjelasan,
                ]
            );
        }
    }
}