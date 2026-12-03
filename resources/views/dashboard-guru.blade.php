@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@push('styles')
<style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 32px; }
    .stat-card {
        background: rgba(255, 253, 248, 0.95); border: 2px solid #f1dcc4; border-radius: 16px;
        padding: 20px 22px; display: flex; align-items: center; gap: 16px;
    }
    .stat-icon { width: 54px; height: 54px; border-radius: 14px; background: #fff0e0; display: flex; align-items: center; justify-content: center; flex: none; }
    .stat-icon img { width: 40px; height: 40px; object-fit: contain; }
    .stat-card .value { font-size: 24px; font-weight: 800; color: #7a2c11; line-height: 1.1; }
    .stat-card .label { font-size: 12.5px; color: #9a5a3a; }
    .stat-card .sub { font-size: 11px; color: #b08968; }

    .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 18px; margin-bottom: 32px; }
    .menu-card {
        background: rgba(255, 253, 248, 0.95); border: 2px solid #f1dcc4; border-radius: 16px; padding: 22px 20px;
        transition: all 0.3s ease; text-decoration: none; display: block;
    }
    .menu-card:hover { transform: translateY(-6px); border-color: #d4a017; box-shadow: 0 12px 25px rgba(193, 68, 14, 0.15); }
    .menu-card .menu-img { display: block; width: 72px; height: 72px; object-fit: contain; margin-bottom: 10px; }
    .menu-card h3 { color: #7a2c11; font-size: 16px; margin-bottom: 6px; }
    .menu-card p { color: #8a6a55; font-size: 12.5px; line-height: 1.45; }

    .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .panel-head .section-title { margin-bottom: 0; }
</style>
@endpush

@section('content')

@php
    $ikon = fn ($nama) => \App\Support\GambarHelper::url('guru', $nama);
    $kelas = fn ($n) => $n >= 90 ? 'baik' : ($n >= 70 ? 'cukup' : 'kurang');
@endphp

<div class="box">
    <h1>Om Swastyastu, {{ $guru->nama }}!</h1>
    <p>Berikut ringkasan aktivitas kelas Anggah-Ungguhing Basa Bali hari ini.</p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        @if ($src = $ikon('stat-siswa'))
            <div class="stat-icon"><img src="{{ $src }}" alt=""></div>
        @endif
        <div>
            <div class="value">{{ $totalSiswa }}</div>
            <div class="label">Total Siswa</div>
        </div>
    </div>

    <div class="stat-card">
        @if ($src = $ikon('stat-materi'))
            <div class="stat-icon"><img src="{{ $src }}" alt=""></div>
        @endif
        <div>
            <div class="value">{{ $totalMateri }}</div>
            <div class="label">Materi Aktif</div>
        </div>
    </div>

    <div class="stat-card">
        @if ($src = $ikon('stat-soal'))
            <div class="stat-icon"><img src="{{ $src }}" alt=""></div>
        @endif
        <div>
            <div class="value">{{ $totalSoal }}</div>
            <div class="label">Total Soal</div>
            <div class="sub">bahan soal latihan siswa</div>
        </div>
    </div>

    <div class="stat-card">
        @if ($src = $ikon('stat-nilai'))
            <div class="stat-icon"><img src="{{ $src }}" alt=""></div>
        @endif
        <div>
            <div class="value">{{ $rataRata ?? '-' }}</div>
            <div class="label">Rata-rata Nilai</div>
            <div class="sub">{{ $jumlahSudahLatihan }} dari {{ $totalSiswa }} siswa sudah latihan semua materi</div>
        </div>
    </div>

</div>

<h2 class="section-title">Menu Pengelolaan</h2>

<div class="menu-grid">

    <a href="/guru/materi" class="menu-card">
        @if ($src = $ikon('menu-materi'))
            <img src="{{ $src }}" class="menu-img" alt="">
        @endif
        <h3>Kelola Materi</h3>
        <p>Tambah, ubah, atau hapus materi Anggah-Ungguhing.</p>
    </a>

    <a href="/guru/soal" class="menu-card">
        @if ($src = $ikon('menu-soal'))
            <img src="{{ $src }}" class="menu-img" alt="">
        @endif
        <h3>Kelola Latihan Soal</h3>
        <p>Tambah atau hapus soal latihan, termasuk soal pilihan ganda buatan sendiri.</p>
    </a>

    <a href="/guru/nilai" class="menu-card">
        @if ($src = $ikon('menu-nilai'))
            <img src="{{ $src }}" class="menu-img" alt="">
        @endif
        <h3>Rekap Nilai</h3>
        <p>Pantau hasil latihan seluruh siswa, terhitung otomatis.</p>
    </a>

    <a href="/dashboard/siswa" class="menu-card">
        @if ($src = $ikon('menu-siswa'))
            <img src="{{ $src }}" class="menu-img" alt="">
        @endif
        <h3>Tampilan Siswa</h3>
        <p>Lihat dashboard, materi, dan latihan seperti yang dilihat siswa, tanpa mencatat progres.</p>
    </a>

</div>

<div class="box">
    <div class="panel-head">
        <h2 class="section-title">Nilai Siswa Terbaru</h2>
        <a href="/guru/nilai" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Latihan</th>
                    <th>Badge</th>
                    <th>Benar</th>
                    <th>Salah</th>
                    <th>Nilai</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $h)
                    <tr>
                        <td>{{ $h->siswa->nama ?? '-' }}</td>
                        <td>{{ $h->materi->nama ?? 'Semua Materi' }}</td>
                        <td>{{ $h->badge }}</td>
                        <td>{{ $h->benar }}</td>
                        <td>{{ $h->salah }}</td>
                        <td><span class="nilai-score {{ $kelas($h->nilai) }}">{{ $h->nilai }}</span></td>
                        <td class="muted">{{ $h->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Belum ada siswa yang mengerjakan latihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection