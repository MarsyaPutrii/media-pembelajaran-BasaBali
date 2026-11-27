@extends('layouts.guru')

@section('title', 'Kelola Latihan Soal')

@section('content')

<div class="page-head">
    <h1>Kelola Latihan Soal</h1>
    <a href="/dashboard/guru" class="btn btn-outline">Kembali</a>
</div>

@if (session('status'))
    <div class="flash">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="flash error">{{ $errors->first() }}</div>
@endif

<div class="notice">
    Soal latihan siswa digabung dari dua sumber: <strong>soal pilihan ganda buatan guru</strong>
    dan <strong>soal otomatis</strong> yang dibuat dari daftar kata (sama dengan flashcard).
    Setiap kali bermain, siswa mendapat 10 soal acak, dan kalau keduanya ada, paling banyak setengahnya dari soal guru.
    Saat ini ada <strong>{{ $soals->count() }}</strong> soal pilihan ganda dan <strong>{{ $totalKata }}</strong> kata.
    @if ($totalSoal < 4)
        Latihan butuh minimal <strong>4 bahan soal</strong> agar bisa dimainkan.
    @endif
</div>

<div class="box">
    <h2 class="section-title">Tambah Soal Pilihan Ganda</h2>

    <form action="/guru/soal/pilihan-ganda" method="POST">
        @csrf

        <div class="form-grid">
            <div class="field full">
                <label>Pertanyaan</label>
                <textarea name="pertanyaan" rows="3" required>{{ old('pertanyaan') }}</textarea>
            </div>

            <div class="field">
                <label>Pilihan A</label>
                <input type="text" name="opsi_a" value="{{ old('opsi_a') }}" required>
            </div>
            <div class="field">
                <label>Pilihan B</label>
                <input type="text" name="opsi_b" value="{{ old('opsi_b') }}" required>
            </div>
            <div class="field">
                <label>Pilihan C</label>
                <input type="text" name="opsi_c" value="{{ old('opsi_c') }}" required>
            </div>
            <div class="field">
                <label>Pilihan D</label>
                <input type="text" name="opsi_d" value="{{ old('opsi_d') }}" required>
            </div>

            <div class="field">
                <label>Jawaban Benar</label>
                <select name="jawaban" required>
                    <option value="" disabled {{ old('jawaban') ? '' : 'selected' }}>Pilih jawaban</option>
                    @foreach (['A', 'B', 'C', 'D'] as $h)
                        <option value="{{ $h }}" {{ old('jawaban') === $h ? 'selected' : '' }}>{{ $h }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Materi (opsional)</label>
                <select name="materi_id">
                    <option value="">Tanpa materi tertentu</option>
                    @foreach ($materis as $m)
                        <option value="{{ $m->id }}" {{ (string) old('materi_id') === (string) $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field full">
                <label>Penjelasan Jawaban (opsional)</label>
                <input type="text" name="penjelasan" value="{{ old('penjelasan') }}" placeholder="Tampil setelah siswa menjawab">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Tambah Soal</button>
        </div>
    </form>
</div>

<div class="box">
    <h2 class="section-title">Daftar Soal Pilihan Ganda <span class="count">{{ $soals->count() }} soal</span></h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pertanyaan</th>
                    <th>Materi</th>
                    <th>Jawaban</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($soals as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($s->pertanyaan, 90) }}</td>
                        <td class="muted">{{ $s->materi->nama ?? '-' }}</td>
                        <td>{{ $s->jawaban }}</td>
                        <td class="aksi">
                            <button type="button" class="btn btn-danger btn-sm"
                                    data-url="/guru/soal/pilihan-ganda/{{ $s->id }}/hapus"
                                    data-nama="{{ \Illuminate\Support\Str::limit($s->pertanyaan, 40) }}"
                                    data-info="Soal ini tidak akan muncul lagi di latihan siswa."
                                    onclick="konfirmasiHapus(this)">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Belum ada soal pilihan ganda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="box">
    <h2 class="section-title">Tambah Kata (untuk Soal Otomatis dan Flashcard)</h2>

    <form action="/guru/soal" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="field">
                <label>Materi</label>
                <select name="materi_id" required>
                    <option value="" disabled {{ old('materi_id') ? '' : 'selected' }}>Pilih materi</option>
                    @foreach ($materis as $m)
                        <option value="{{ $m->id }}" {{ (string) old('materi_id') === (string) $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Kata Bali</label>
                <input type="text" name="kata_bali" value="{{ old('kata_bali') }}" placeholder="Contoh: Ngandika" required>
            </div>

            <div class="field">
                <label>Arti dalam Bahasa Indonesia</label>
                <input type="text" name="arti_indonesia" value="{{ old('arti_indonesia') }}" placeholder="Contoh: Berbicara" required>
            </div>

            <div class="field">
                <label>Gambar Kata (opsional)</label>
                <input type="file" name="gambar" accept="image/*">
                <div class="hint">Disarankan sekitar 320 x 320 piksel, maksimal 2 MB.</div>
            </div>

            <div class="field">
                <label>Contoh Kalimat (opsional)</label>
                <input type="text" name="contoh_kalimat" value="{{ old('contoh_kalimat') }}">
            </div>

            <div class="field">
                <label>Terjemahan Contoh (opsional)</label>
                <input type="text" name="contoh_terjemahan" value="{{ old('contoh_terjemahan') }}">
            </div>

            <div class="field">
                <label>Audio Pelafalan (opsional)</label>
                <input type="file" name="audio" accept=".mp3,.m4a,.mp4,.aac,.ogg,.opus,.wav,.webm">
                <div class="hint">MP3, M4A, atau MP4 (audio), maksimal 5 MB. Tombol suara muncul di flashcard.</div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Tambah Kata</button>
        </div>
    </form>
</div>

@foreach ($materis as $m)
    <div class="box">
        <h2 class="section-title">{{ $m->nama }} <span class="count">{{ $m->kosakatas->count() }} kata</span></h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Kata Bali</th>
                        <th>Arti</th>
                        <th>Contoh Kalimat</th>
                        <th>Audio</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($m->kosakatas as $k)
                        <tr>
                            <td>
                                @if ($img = \App\Support\GambarHelper::url('kosakata', \Illuminate\Support\Str::slug($k->kata_bali)))
                                    <img class="thumb" src="{{ $img }}" alt="">
                                @endif
                            </td>
                            <td><strong>{{ $k->kata_bali }}</strong></td>
                            <td>{{ $k->arti_indonesia }}</td>
                            <td class="muted">{{ $k->contoh_kalimat }}</td>
                            <td>{{ \App\Support\GambarHelper::urlAudio(\Illuminate\Support\Str::slug($k->kata_bali)) ? 'Ada' : '-' }}</td>
                            <td class="aksi">
                                <button type="button" class="btn btn-danger btn-sm"
                                        data-url="/guru/soal/{{ $k->id }}/hapus"
                                        data-nama="{{ $k->kata_bali }}"
                                        data-info="Kata ini hilang dari flashcard dan tidak lagi muncul sebagai soal latihan."
                                        onclick="konfirmasiHapus(this)">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">Belum ada kata di materi ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endforeach

@include('partials.hapus-modal')

@endsection