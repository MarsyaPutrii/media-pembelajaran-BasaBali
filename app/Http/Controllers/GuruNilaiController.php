<?php

namespace App\Http\Controllers;

use App\Models\HasilLatihan;
use App\Models\Materi;
use App\Models\Siswa;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

class GuruNilaiController extends Controller implements HasMiddleware
{
    // Hanya guru yang sudah login yang boleh membuka halaman ini
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if (!session('guru_id')) {
                    return redirect('/');
                }

                return $next($request);
            },
        ];
    }

    public function index()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $materis = Materi::orderBy('urutan')->get();
        $semuaHasil = HasilLatihan::orderByDesc('id')->get();

        // 1. Latihan SEMUA materi (dari dashboard): materi_id kosong
        $riwayatSemua = $semuaHasil->whereNull('materi_id')->groupBy('siswa_id');

        $baris = $siswas->map(function ($siswa) use ($riwayatSemua) {
            $milikSiswa = $riwayatSemua->get($siswa->id, collect());

            return (object) [
                'siswa' => $siswa,
                'percobaan' => $milikSiswa->count(),
                'terakhir' => $milikSiswa->first(),
            ];
        });

        $sudah = $baris->filter(fn ($b) => $b->terakhir)->values();

        $rataRata = $sudah->isEmpty()
            ? null
            : (int) round($sudah->avg(fn ($b) => $b->terakhir->nilai));

        // 2. Latihan PER materi: hasil terakhir tiap siswa pada tiap materi
        $perMateri = $semuaHasil->whereNotNull('materi_id')
            ->groupBy('siswa_id')
            ->map(fn ($daftar) => $daftar->groupBy('materi_id')->map(fn ($g) => $g->first()));

        $rataMateri = $materis->mapWithKeys(function ($materi) use ($perMateri) {
            $nilai = $perMateri->map(fn ($p) => $p->get($materi->id))
                ->filter()
                ->map(fn ($h) => $h->nilai);

            return [$materi->id => $nilai->isEmpty() ? null : (int) round($nilai->avg())];
        });

        return view('guru-nilai', [
            'baris' => $baris,
            'materis' => $materis,
            'perMateri' => $perMateri,
            'rataMateri' => $rataMateri,
            'rataRata' => $rataRata,
            'sudah' => $sudah->count(),
            'total' => $siswas->count(),
        ]);
    }
}