@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Admin: '.$proyek->nama)
@section('content')
<p class="mute small"><a href="{{ route('admin.index') }}">Panel admin</a> / {{ $proyek->nama }}</p>
<h1 class="h1s">{{ $proyek->nama }}</h1>
@if ($errors->any())<div class="errbox" role="alert">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

<div class="detail">
<div class="stack">
    <section class="card">
        <div class="split"><h2>Tahap {{ $proyek->tahap_aktif }} · {{ config('jejakdana.tahap')[$proyek->tahap_aktif] }}</h2>
            @if ($proyek->tahap_aktif < 4)
                <form method="post" action="{{ route('admin.tahap.maju', $proyek) }}">@csrf<button class="btn" type="submit">Maju ke tahap berikutnya</button></form>
            @endif</div>
        <p class="mute small">Proyek hanya bisa maju bila semua dokumen wajib tahap berjalan sudah dipublikasikan.</p>
        @foreach (config("jejakdana.dokumen_wajib.{$proyek->tahap_aktif}") as $jenis)
            <div class="trow plain"><span>{{ $jenis }}</span>
                <span class="chip {{ $proyek->dokumen->where('tahap', $proyek->tahap_aktif)->contains('jenis', $jenis) ? 'ok' : 'warn' }}">{{ $proyek->dokumen->where('tahap', $proyek->tahap_aktif)->contains('jenis', $jenis) ? 'Tersedia' : 'Belum ada' }}</span></div>
        @endforeach
    </section>

    <form class="card form" method="post" action="{{ route('admin.dokumen.store', $proyek) }}">
        @csrf
        <h2>Publikasikan dokumen</h2>
        <div class="two">
            <label>Tahap
                <select name="tahap">@foreach (config('jejakdana.tahap') as $n => $nama)<option value="{{ $n }}" @selected(old('tahap', $proyek->tahap_aktif) == $n)>Tahap {{ $n }} · {{ $nama }}</option>@endforeach</select>
            </label>
            <label>Jenis dokumen
                <select name="jenis">@foreach (config('jejakdana.dokumen_wajib') as $n => $docs)<optgroup label="Tahap {{ $n }}">@foreach ($docs as $d)<option @selected(old('jenis') === $d)>{{ $d }}</option>@endforeach</optgroup>@endforeach</select>
            </label>
        </div>
        <label>Tautan dokumen (opsional)<input name="url" value="{{ old('url') }}" placeholder="https://drive.google.com/..."></label>
        <button class="btn" type="submit">Publikasikan</button>
    </form>
</div>

<div class="stack">
    <section class="card">
        <h2>Termin</h2>
        <p class="mute small">Terserap {{ Fmt::rp($proyek->terserap()) }} dari {{ Fmt::rp($proyek->pagu) }}</p>
        @foreach ($proyek->termin as $t)
            <div class="trow"><span>{{ $t->keterangan ?? 'Termin '.$t->urutan }}</span><b>{{ Fmt::rp($t->nilai) }}</b><span class="chip {{ $t->status === 'dibayar' ? 'ok' : 'warn' }}">{{ ucfirst($t->status) }}</span></div>
        @endforeach
    </section>
    <form class="card form" method="post" action="{{ route('admin.termin.store', $proyek) }}">
        @csrf
        <h2>Tambah termin</h2>
        <label>Nilai (rupiah)<input type="number" name="nilai" min="1" value="{{ old('nilai') }}" required></label>
        <div class="two">
            <label>Status<select name="status"><option value="dibayar">Dibayar</option><option value="ditahan">Ditahan</option><option value="belum">Belum</option></select></label>
            <label>Tanggal<input type="date" name="tanggal" value="{{ old('tanggal') }}"></label>
        </div>
        <label>Keterangan<input name="keterangan" maxlength="120" value="{{ old('keterangan') }}"></label>
        <button class="btn" type="submit">Tambah termin</button>
    </form>
</div>
</div>
@endsection
