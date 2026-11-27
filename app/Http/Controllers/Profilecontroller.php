<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|max:2048', // maksimal 2MB, harus file gambar
        ]);

        $path = $request->file('foto')->store('profil', 'public');

        if (session('role') === 'siswa' && session('siswa_id')) {
            $siswa = Siswa::find(session('siswa_id'));
            $siswa->update(['foto' => $path]);

            return redirect('/dashboard/siswa');
        }

        if (session('role') === 'guru' && session('guru_id')) {
            $guru = Guru::find(session('guru_id'));
            $guru->update(['foto' => $path]);

            return redirect('/dashboard/guru');
        }

        return redirect('/');
    }
}