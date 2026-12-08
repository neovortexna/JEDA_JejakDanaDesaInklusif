@extends('layouts.app')
@section('title', 'Kirim bukti lapangan')
@section('content')
<h1 class="h1s">Kirim bukti lapangan</h1>
<div class="detail">
<form class="card form" method="post" action="{{ route('laporan.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($errors->any())
        <div class="errbox" role="alert"><b>Laporan belum terkirim.</b> Periksa isian yang bertanda merah.</div>
    @endif

    <label>Pilih proyek
        <select name="proyek_id" required>
            <option value="">Pilih proyek</option>
            @foreach ($proyek as $p)
                <option value="{{ $p->id }}" @selected(old('proyek_id', $pilih) == $p->id)>{{ $p->nama }}</option>
            @endforeach
        </select>
        @error('proyek_id')<span class="err">{{ $message }}</span>@enderror
    </label>

    <fieldset>
        <legend>Kesesuaian dengan klaim pelaksana</legend>
        <label class="inline"><input type="radio" name="kesesuaian" value="sesuai" @checked(old('kesesuaian') === 'sesuai')> Sesuai</label>
        <label class="inline"><input type="radio" name="kesesuaian" value="tidak_sesuai" @checked(old('kesesuaian') === 'tidak_sesuai')> Tidak Sesuai</label>
        @error('kesesuaian')<span class="err">{{ $message }}</span>@enderror
    </fieldset>

    <label>Catatan lapangan
        <textarea name="catatan" rows="5" maxlength="1000" required placeholder="Apa yang Anda lihat di lokasi?">{{ old('catatan') }}</textarea>
        @error('catatan')<span class="err">{{ $message }}</span>@enderror
    </label>

    <label>Foto bukti (opsional, maksimal 3 MB)
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
        @error('foto')<span class="err">{{ $message }}</span>@enderror
    </label>

    <div class="two">
        <label>Nama
            <input name="nama_pelapor" value="{{ old('nama_pelapor') }}" maxlength="60" required placeholder="Contoh: Agus Santoso">
            @error('nama_pelapor')<span class="err">{{ $message }}</span>@enderror
        </label>
        <label>RW (opsional)
            <input name="rw" value="{{ old('rw') }}" maxlength="5" placeholder="03">
            @error('rw')<span class="err">{{ $message }}</span>@enderror
        </label>
    </div>

    <div class="hp" aria-hidden="true"><label>Jangan diisi<input name="website" tabindex="-1" autocomplete="off"></label></div>

    <button class="btn" type="submit">Kirim laporan</button>
</form>

<aside class="card stack">
    <h2>Setelah Anda kirim</h2>
    <ol class="steps">
        <li>Anda mendapat kode pelacakan, misalnya JD-2026-0007.</li>
        <li>Admin kelurahan memverifikasi laporan Anda.</li>
        <li>Kelurahan menjawab, dan jawabannya tampil terbuka di Pusat Laporan.</li>
    </ol>
    <p class="mute small">Di halaman publik nama Anda disingkat (contoh: Agus S., RW 03).</p>
</aside>
</div>
@endsection
