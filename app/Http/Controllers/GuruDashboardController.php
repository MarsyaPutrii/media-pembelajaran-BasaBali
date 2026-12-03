<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\HasilLatihan;
use App\Models\Kosakata;
use App\Models\Materi;
use App\Models\Siswa;
use App\Models\Soal;

class GuruDashboardController extends Controller
{
    public function index()
    {
        if (!session('guru_id')) {
            return redirect('/');
        }

        $guru = Guru::find(session('guru_id'));

        if (!$guru) {
            session()->forget(['role', 'guru_id', 'guru_nama']);
            return redirect('/');
        }

        // Hasil latihan terakhir milik masing-masing siswa
        $terakhirPerSiswa = HasilLatihan::whereNull('materi_id')->orderByDesc('id')->get()->unique('siswa_id');

        $rataRata = $terakhirPerSiswa->isEmpty()
            ? null
            : (int) round($terakhirPerSiswa->avg(fn ($h) => $h->nilai));

        return view('dashboard-guru', [
            'guru' => $guru,
            'totalSiswa' => Siswa::count(),
            'totalMateri' => Materi::count(),
            'totalSoal' => Kosakata::count() + Soal::count(),
            'rataRata' => $rataRata,
            'jumlahSudahLatihan' => $terakhirPerSiswa->count(),
            'terbaru' => HasilLatihan::with(['siswa', 'materi'])->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}