<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Menampilkan halaman login gabungan
    public function index()
    {
        return view('login');
    }

    // Memproses form login: cek dulu ke tabel siswa, kalau tidak cocok baru cek ke tabel guru
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // 1. Coba cocokkan sebagai SISWA (username = nama, password = NIS)
        $siswa = Siswa::where('nama', $username)->first();

        if ($siswa && $siswa->nis === $password) {
            session()->forget(['guru_id', 'guru_nama']);
            session([
                'role' => 'siswa',
                'siswa_id' => $siswa->id,
                'siswa_nama' => $siswa->nama,
            ]);

            return redirect('/dashboard/siswa');
        }

        // 2. Kalau bukan siswa, coba cocokkan sebagai GURU (username = nama, password = kode guru)
        $guru = Guru::where('nama', $username)->first();

        if ($guru && Hash::check($password, $guru->password)) {
            session()->forget(['siswa_id', 'siswa_nama']);
            session([
                'role' => 'guru',
                'guru_id' => $guru->id,
                'guru_nama' => $guru->nama,
            ]);

            return redirect('/dashboard/guru');
        }

        // 3. Tidak cocok dengan siswa maupun guru
        return back()->withErrors([
            'username' => 'Nama dan password tidak cocok. Coba periksa lagi ya.',
        ])->withInput();
    }
}