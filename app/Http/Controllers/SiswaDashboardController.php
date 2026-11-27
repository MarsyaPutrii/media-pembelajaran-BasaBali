<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Progres;
use App\Models\HasilLatihan;
use App\Models\Siswa;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        if (!session('siswa_id')) {
            return redirect('/login/siswa');
        }

        $siswa = Siswa::find(session('siswa_id'));

        // Kalau ternyata siswa sudah dihapus dari database tapi session masih ada
        if (!$siswa) {
            session()->forget(['siswa_id', 'siswa_nama']);
            return redirect('/login/siswa');
        }

        // Ambil semua materi, urut sesuai kolom urutan
        $materis = Materi::orderBy('urutan')->get();

        // Ambil progres milik siswa ini saja, dikelompokkan per materi_id biar gampang dicocokkan
        $progresList = Progres::where('siswa_id', $siswa->id)
            ->get()
            ->keyBy('materi_id');

        // Gabungkan setiap materi dengan status & nilai progres siswa ini
        $materis = $materis->map(function ($materi) use ($progresList) {
            $progres = $progresList->get($materi->id);

            $materi->status = $progres->status ?? 'belum';
            $materi->nilai = $progres->nilai ?? null;

            return $materi;
        });

        // Hitung persentase progress keseluruhan
        $totalMateri = $materis->count();
        $selesaiCount = $materis->where('status', 'selesai')->count();
        $persenProgress = $totalMateri > 0 ? round(($selesaiCount / $totalMateri) * 100) : 0;

        return view('dashboard-siswa', [
            'siswa' => $siswa,
            'materis' => $materis,
            'persenProgress' => $persenProgress,
            'hasil' => HasilLatihan::where('siswa_id', $siswa->id)->latest()->first(),
        ]);
    }
}