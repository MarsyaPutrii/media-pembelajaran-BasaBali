<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use App\Models\HasilLatihan;
use App\Models\Siswa;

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
        $riwayat = HasilLatihan::orderByDesc('id')->get()->groupBy('siswa_id');

        $baris = $siswas->map(function ($siswa) use ($riwayat) {
            $milikSiswa = $riwayat->get($siswa->id, collect());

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

        return view('guru-nilai', [
            'baris' => $baris,
            'rataRata' => $rataRata,
            'sudah' => $sudah->count(),
            'total' => $siswas->count(),
        ]);
    }
}