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
                'Dalam Basa Alus Sor, kata "pulang" adalah ...',
                'mantuk', 'budal', 'rauh', 'mamargi',
                'B',
                'Budal adalah "pulang" dalam Basa Alus Sor. Mantuk dipakai dalam Basa Alus Singgih.',
            ],
            [
                'Dalam Basa Alus Madia, kata "makan" adalah ...',
                'marayunan', 'ngajeng', 'sirep', 'margi',
                'B',
                'Ngajeng adalah "makan" dalam Basa Alus Madia. Marayunan dipakai dalam Basa Alus Singgih.',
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