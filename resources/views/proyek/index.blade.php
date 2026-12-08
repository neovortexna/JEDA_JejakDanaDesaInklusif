@extends('layouts.app')
@section('title', 'Jelajah proyek')
@section('content')
<h1 class="h1s">Jelajah proyek</h1>
<form class="filters" method="get" action="{{ route('proyek.index') }}">
    <label>Bidang
        <select name="bidang">
            <option value="">Semua bidang</option>
            @foreach ($bidang as $b)
                <option value="{{ $b->id }}" @selected(($filter['bidang'] ?? null) == $b->id)>{{ $b->nama }}</option>
            @endforeach
        </select>
    </label>
    <label>Tahap
        <select name="tahap">
            <option value="">Semua tahap</option>
            @foreach (config('jejakdana.tahap') as $n => $nama)
                <option value="{{ $n }}" @selected(($filter['tahap'] ?? null) == $n)>Tahap {{ $n }} · {{ $nama }}</option>
            @endforeach
        </select>
    </label>
    <label class="grow">Cari proyek
        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Nama proyek atau pelaksana" maxlength="80">
    </label>
    <button class="btn" type="submit">Terapkan</button>
</form>

@if ($proyek->isEmpty())
    <div class="card empty">
        <h2>Tidak ada proyek yang cocok</h2>
        <p class="mute">Ubah kata kunci atau pilih Semua bidang dan Semua tahap.</p>
        <a class="btn ghost" href="{{ route('proyek.index') }}">Hapus filter</a>
    </div>
@else
    <div class="grid3">
        @foreach ($proyek as $p)
            @include('partials.kartu', ['p' => $p])
        @endforeach
    </div>
@endif
@endsection
