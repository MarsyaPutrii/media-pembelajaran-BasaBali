<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Progres;

class MateriController extends Controller
{
    public function show($slug)
    {
        // Guru yang login boleh melihat halaman ini sebagai pratinjau (progres tidak dicatat)
        $pratinjau = !session('siswa_id') && session('guru_id');

        if (!session('siswa_id') && !$pratinjau) {
            return redirect('/');
        }

        $materi = Materi::where('slug', $slug)->with(['kosakatas', 'bahanAjars', 'soals'])->firstOrFail();

        if (!$pratinjau) {
            // Membuka materi = "Sedang Belajar" (status yang sudah "Selesai" tidak diturunkan)
            $progres = Progres::firstOrCreate(
                ['siswa_id' => session('siswa_id'), 'materi_id' => $materi->id],
                ['status' => 'proses']
            );

            // Materi yang hanya berisi teks penjelasan dianggap selesai begitu dibuka
            if ($materi->kosakatas->isEmpty() && $materi->bahanAjars->isEmpty() && $progres->status !== 'selesai') {
                $progres->update(['status' => 'selesai']);
            }
        }

        return view('materi-detail', ['materi' => $materi]);
    }

    // Dipanggil otomatis saat siswa sudah membuka semua kartu flashcard di materi ini
    public function selesai($slug)
    {
        if (!session('siswa_id') && !session('guru_id')) {
            return response()->json(['ok' => false], 401);
        }

        // Pratinjau guru: tidak ada yang dicatat
        if (!session('siswa_id')) {
            return response()->json(['ok' => true, 'pratinjau' => true]);
        }

        $materi = Materi::where('slug', $slug)->firstOrFail();

        Progres::updateOrCreate(
            ['siswa_id' => session('siswa_id'), 'materi_id' => $materi->id],
            ['status' => 'selesai']
        );

        return response()->json(['ok' => true]);
    }
}