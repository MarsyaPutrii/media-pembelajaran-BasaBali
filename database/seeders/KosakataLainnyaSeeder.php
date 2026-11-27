<?php

namespace Database\Seeders;

use App\Models\Kosakata;
use App\Models\Materi;
use Illuminate\Database\Seeder;

class KosakataLainnyaSeeder extends Seeder
{
    public function run(): void
    {
        // Format tiap baris: [kata Bali, arti Indonesia, ikon]
        // Seeder ini aman dijalankan berulang (tidak membuat data dobel).
        $data = [

            'alus-sor' => [
                ['padem',     'Mati',          '🕊️'],
                ['budal',     'Pulang',        '🏠'],
                ['matur',     'Berbicara',     '🗣️'],
                ['ngatonang', 'Melihat',       '👀'],
                ['miragi',    'Mendengarkan',  '👂'],
                ['ipun',      'Beliau',        '👤'],
                ['tambet',    'Bodoh',         '🤔'],
                ['wasta',     'Nama',          '🏷️'],
            ],

            'alus-mider' => [
                ['rauh',     'Datang',               '👋'],
                ['mamargi',  'Berjalan',             '🚶'],
                ['lali',     'Lupa',                 '🤷'],
                ['jinah',    'Uang',                 '💰'],
                ['puput',    'Selesai',              '✅'],
                ['alit',     'Kecil',                '🤏'],
                ['kanin',    'Luka (kena pisau)',    '🩹'],
            ],

            'madya' => [
                ['tiang',   'Saya',      '🙋'],
                ['nika',    'Itu',       '👉'],
                ['sirep',   'Tidur',     '😴'],
                ['margi',   'Jalan',     '🛣️'],
                ['ngajeng', 'Makan',     '🍽️'],
                ['ampun',   'Sudah',     '👍'],
                ['ten',     'Tidak',     '🚫'],
                ['sira',    'Siapa',     '❓'],
            ],

            // Basa Kasar/Andap berupa kalimat, jadi tiap kartu = satu kalimat.
            // Terjemahan di bawah adalah DRAF, mohon diperiksa kembali.
            'kasar' => [
                ['Beli suba madaar?',                       'Kakak sudah makan?',                           '🍚'],
                ['Dé dadi silih tugasé ané ibi?',           'Dé, boleh pinjam tugas yang kemarin?',         '📝'],
                ['Buin mani lakar kija malali Dé?',         'Besok mau ke mana jalan-jalan, Dé?',           '🌴'],
                ['Bes joh ditu, mai paekang gigis!',        'Terlalu jauh di situ, sini dekatkan sedikit!', '📍'],
            ],
        ];

        foreach ($data as $slug => $daftar) {
            $materi = Materi::where('slug', $slug)->first();

            if (!$materi) {
                continue; // materi belum ada, lewati
            }

            foreach ($daftar as $i => [$kata, $arti, $icon]) {
                Kosakata::updateOrCreate(
                    [
                        'materi_id' => $materi->id,
                        'kata_bali' => ucfirst($kata),
                    ],
                    [
                        'arti_indonesia' => $arti,
                        'icon' => $icon,
                        'urutan' => $i + 1,
                    ]
                );
            }
        }
    }
}