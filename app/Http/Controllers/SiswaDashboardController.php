<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\HasilLatihan;
use App\Models\Materi;
use App\Models\Progres;
use App\Models\Siswa;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        // Guru yang login boleh melihat tampilan ini sebagai pratinjau (tidak ada yang dicatat)
        $pratinjau = !session('siswa_id') && session('guru_id');

        if (!session('siswa_id') && !$pratinjau) {
            return redirect('/');
        }

        if ($pratinjau) {
            $guru = Guru::find(session('guru_id'));

            if (!$guru) {
                session()->forget(['role', 'guru_id', 'guru_nama']);
                return redirect('/');
            }

            // Siswa tiruan, tidak disimpan ke database
            $siswa = new Siswa(['nama' => $guru->nama]);
            $progresList = collect();
            $hasil = null;
        } else {
            $siswa = Siswa::find(session('siswa_id'));

            // Kalau siswa sudah dihapus dari database tapi session masih ada
            if (!$siswa) {
                session()->forget(['siswa_id', 'siswa_nama']);
                return redirect('/');
            }

            $progresList = Progres::where('siswa_id', $siswa->id)->get()->keyBy('materi_id');
            $hasil = HasilLatihan::with('materi')->where('siswa_id', $siswa->id)->latest()->first();
        }

        // Gabungkan setiap materi dengan status progres siswa ini
        $materis = Materi::orderBy('urutan')->get()->map(function ($materi) use ($progresList) {
            $progres = $progresList->get($materi->id);

            $materi->status = $progres->status ?? 'belum';
            $materi->nilai = $progres->nilai ?? null;

            return $materi;
        });

        $totalMateri = $materis->count();
        $selesaiCount = $materis->where('status', 'selesai')->count();
        $persenProgress = $totalMateri > 0 ? round(($selesaiCount / $totalMateri) * 100) : 0;

        return view('dashboard-siswa', [
            'siswa' => $siswa,
            'materis' => $materis,
            'persenProgress' => $persenProgress,
            'hasil' => $hasil,
            'pratinjau' => (bool) $pratinjau,
        ]);
    }
}