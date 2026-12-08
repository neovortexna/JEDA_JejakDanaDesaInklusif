@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<div class="split"><h1 class="h1s">Panel admin</h1>
    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn ghost" type="submit">Keluar</button></form></div>
<section class="card">
    <div class="split"><h2>Laporan warga</h2><a class="btn" href="{{ route('admin.laporan', ['status' => 'menunggu']) }}">{{ $menunggu }} menunggu verifikasi</a></div>
</section>
<section class="card">
    <h2>Kelola proyek</h2>
    @foreach ($proyek as $p)
        <a class="trow plain" href="{{ route('admin.proyek', $p) }}"><b>{{ $p->nama }}</b><span class="mute">Tahap {{ $p->tahap_aktif }} · {{ $p->pelaksana->nama }}</span></a>
    @endforeach
</section>
@endsection
