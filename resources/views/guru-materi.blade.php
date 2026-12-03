@extends('layouts.guru')

@section('title', 'Kelola Materi')

@section('content')

<div class="page-head">
    <h1>Kelola Materi</h1>
    <a href="/dashboard/guru" class="btn btn-outline">Kembali</a>
</div>

@if (session('status'))
    <div class="flash">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="flash error">{{ $errors->first() }}</div>
@endif

<div class="notice">
    Sebuah materi bisa berisi <strong>flashcard kata</strong> (tambahkan lewat menu Kelola Latihan Soal),
    <strong>file bahan ajar</strong> seperti PPT, PDF, atau Word, atau keduanya.
</div>

<div class="box">
    <h2 class="section-title">{{ $edit ? 'Ubah Materi' : 'Tambah Materi' }}</h2>

    <form action="{{ $edit ? '/guru/materi/' . $edit->id : '/guru/materi' }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="field">
                <label>Nama Materi</label>
                <input type="text" name="nama" value="{{ old('nama', $edit->nama ?? '') }}" placeholder="Contoh: Basa Alus Singgih" required>
            </div>

            <div class="field">
                <label>Deskripsi Singkat</label>
                <input type="text" name="deskripsi" value="{{ old('deskripsi', $edit->deskripsi ?? '') }}" placeholder="Tampil di kartu materi siswa">
            </div>

            <div class="field full">
                <label>Penjelasan</label>
                <textarea name="penjelasan" rows="6" placeholder="Penjelasan materi yang tampil di halaman materi siswa">{{ old('penjelasan', $edit->penjelasan ?? '') }}</textarea>
                <div class="hint">Pisahkan antar paragraf dengan satu baris kosong.</div>
            </div>

            <div class="field full">
                <label>Gambar Materi (opsional)</label>
                <input type="file" name="gambar" accept="image/*">
                <div class="hint">
                    Disarankan sekitar 320 x 320 piksel, maksimal 2 MB.
                    {{ $edit ? 'Kosongkan jika tidak ingin mengganti gambar.' : '' }}
                </div>
            </div>

            <div class="field">
                <label>File Bahan Ajar (opsional)</label>
                <input type="file" name="bahan" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.odp,.odt,.ods">
                <div class="hint">PDF, PPT, Word, atau Excel, maksimal 30 MB.</div>
            </div>

            <div class="field">
                <label>Judul File (opsional)</label>
                <input type="text" name="judul_bahan" value="{{ old('judul_bahan') }}" placeholder="Kalau kosong, memakai nama file">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Tambah Materi' }}</button>
            @if ($edit)
                <a href="/guru/materi" class="btn btn-outline">Batal</a>
            @endif
        </div>
    </form>
</div>

@if ($edit)
    <div class="box">
        <h2 class="section-title">Bahan Ajar: {{ $edit->nama }} <span class="count">{{ $edit->bahanAjars->count() }} file</span></h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Ukuran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($edit->bahanAjars as $b)
                        <tr>
                            <td><strong>{{ $b->judul }}</strong><div class="muted" style="font-size:12px;">{{ $b->nama_asli }}</div></td>
                            <td>{{ strtoupper($b->ekstensi) }}</td>
                            <td>{{ $b->ukuran_teks }}</td>
                            <td class="aksi">
                                <a href="/bahan/{{ $b->id }}?unduh=1" class="btn btn-outline btn-sm">Unduh</a>
                                <button type="button" class="btn btn-danger btn-sm"
                                        data-url="/guru/bahan/{{ $b->id }}/hapus"
                                        data-nama="{{ $b->judul }}"
                                        data-info="File ini tidak lagi bisa dibuka atau diunduh siswa."
                                        onclick="konfirmasiHapus(this)">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Belum ada file bahan ajar di materi ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form action="/guru/materi/{{ $edit->id }}/bahan" method="POST" enctype="multipart/form-data" style="margin-top:20px;">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label>Tambah File Bahan Ajar</label>
                    <input type="file" name="bahan" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.odp,.odt,.ods" required>
                </div>
                <div class="field">
                    <label>Judul File (opsional)</label>
                    <input type="text" name="judul_bahan" placeholder="Kalau kosong, memakai nama file">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Unggah File</button>
        </form>
    </div>
@endif

<div class="box">
    <h2 class="section-title">Daftar Materi <span class="count">{{ $materis->count() }} materi</span></h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Kata</th>
                    <th>Bahan Ajar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materis as $m)
                    <tr>
                        <td>
                            @if ($img = \App\Support\GambarHelper::url('materi', $m->slug))
                                <img class="thumb" src="{{ $img }}" alt="">
                            @endif
                        </td>
                        <td><strong>{{ $m->nama }}</strong></td>
                        <td>{{ $m->deskripsi }}</td>
                        <td>{{ $m->kosakatas_count }}</td>
                        <td>{{ $m->bahan_ajars_count }} file</td>
                        <td class="aksi">
                            <a href="/materi/{{ $m->slug }}" class="btn btn-outline btn-sm">Lihat</a>
                            <a href="/guru/materi/{{ $m->id }}/edit" class="btn btn-outline btn-sm">Ubah</a>
                            <button type="button" class="btn btn-danger btn-sm"
                                    data-url="/guru/materi/{{ $m->id }}/hapus"
                                    data-nama="{{ $m->nama }}"
                                    data-info="Semua kata, soal, file bahan ajar, dan progres belajar siswa pada materi ini ikut terhapus. Tindakan ini tidak bisa dibatalkan."
                                    onclick="konfirmasiHapus(this)">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">Belum ada materi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.hapus-modal')

@endsection