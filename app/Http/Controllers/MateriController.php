<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Progres;

class MateriController extends Controller
{
    public function show($slug)
    {
        if (!session('siswa_id')) {
            return redirect('/');
        }

        $materi = Materi::where('slug', $slug)->with('kosakatas')->firstOrFail();

        Progres::firstOrCreate(
            ['siswa_id' => session('siswa_id'), 'materi_id' => $materi->id],
            ['status' => 'proses']
        );

        return view('materi-detail', ['materi' => $materi]);
    }
}