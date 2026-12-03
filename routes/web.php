<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\GuruMateriController;
use App\Http\Controllers\GuruSoalController;
use App\Http\Controllers\GuruNilaiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\BahanController;

Route::get('/', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);

Route::get('/dashboard/siswa', [SiswaDashboardController::class, 'index']);
Route::get('/dashboard/guru', [GuruDashboardController::class, 'index']);

Route::get('/pengenalan', function () {
    if (!session('siswa_id') && !session('guru_id')) {
        return redirect('/');
    }
    return view('pengenalan', ['materis' => \App\Models\Materi::orderBy('urutan')->get()]);
});

Route::get('/materi/{slug}', [MateriController::class, 'show']);
Route::post('/materi/{slug}/selesai', [MateriController::class, 'selesai']);

Route::get('/bahan/{bahan}', [BahanController::class, 'tampil']);

Route::get('/latihan/{slug?}', [LatihanController::class, 'index']);
Route::post('/latihan/selesai', [LatihanController::class, 'selesai']);

// Halaman pengelolaan guru
Route::prefix('guru')->group(function () {
    Route::get('/materi', [GuruMateriController::class, 'index']);
    Route::get('/materi/{materi}/edit', [GuruMateriController::class, 'edit']);
    Route::post('/materi', [GuruMateriController::class, 'store']);
    Route::post('/materi/{materi}', [GuruMateriController::class, 'update']);
    Route::post('/materi/{materi}/hapus', [GuruMateriController::class, 'destroy']);
    Route::post('/materi/{materi}/bahan', [GuruMateriController::class, 'tambahBahan']);
    Route::post('/bahan/{bahan}/hapus', [GuruMateriController::class, 'hapusBahan']);

    Route::get('/soal', [GuruSoalController::class, 'index']);
    Route::post('/soal', [GuruSoalController::class, 'store']);
    Route::post('/soal/pilihan-ganda', [GuruSoalController::class, 'storeSoal']);
    Route::get('/soal/pilihan-ganda/{soal}/edit', [GuruSoalController::class, 'editSoal']);
    Route::post('/soal/pilihan-ganda/{soal}', [GuruSoalController::class, 'updateSoal']);
    Route::get('/kata/{kosakata}/edit', [GuruSoalController::class, 'editKata']);
    Route::post('/kata/{kosakata}', [GuruSoalController::class, 'updateKata']);
    Route::post('/soal/pilihan-ganda/{soal}/hapus', [GuruSoalController::class, 'destroySoal']);
    Route::post('/soal/{kosakata}/hapus', [GuruSoalController::class, 'destroy']);

    Route::get('/nilai', [GuruNilaiController::class, 'index']);
});

Route::post('/profile/foto', [ProfileController::class, 'uploadFoto']);

Route::get('/logout', function () {
    session()->forget(['role', 'siswa_id', 'siswa_nama', 'guru_id', 'guru_nama']);
    session()->invalidate();

    return redirect('/');
});