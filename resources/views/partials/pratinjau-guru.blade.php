{{-- Pita penanda: tampil hanya saat guru melihat halaman siswa (mode pratinjau) --}}
@if (session('guru_id') && !session('siswa_id'))
    <div style="background: #fff6df; color: #8a6a1d; border-bottom: 2px solid #f1dcc4; padding: 10px 20px; text-align: center; font-size: 13.5px; font-weight: 700; font-family: 'Baloo 2', 'Segoe UI', sans-serif;">
        Mode pratinjau guru: kamu sedang melihat tampilan siswa. Progres, nilai, dan badge tidak dicatat.
        <a href="/dashboard/guru" style="color: #c1440e; margin-left: 10px; white-space: nowrap;">Kembali ke Dashboard Guru</a>
    </div>
@endif