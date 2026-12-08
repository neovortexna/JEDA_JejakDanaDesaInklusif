@extends('layouts.app')
@section('title', 'Laporan warga')
@section('content')
<h1 class="h1s">Pusat laporan warga</h1>
<section class="metrics">
    <div class="card"><span class="mute">Total laporan</span><strong class="big">{{ $total }}</strong></div>
    <div class="card"><span class="mute">Sesuai</span><strong class="big teal">{{ $sesuai }}</strong></div>
    <div class="card"><span class="mute">Tidak Sesuai</span><strong class="big warnt">{{ $tidak }}</strong></div>
</section>
<section class="card">
    <div class="split"><h2>Daftar laporan</h2><a class="btn ghost" href="{{ route('laporan.lacak') }}">Lacak dengan kode</a></div>
    @forelse ($laporan as $l)
        <article class="lrow">
            <div>
                <b>{{ $l->pelaporPublik() }}</b>
                <div class="mute small">{{ $l->created_at->format('d/m/Y') }} · <a href="{{ route('proyek.show', $l->proyek) }}">{{ $l->proyek->nama }}</a></div>
            </div>
            <span class="chip {{ $l->kesesuaian === 'sesuai' ? 'ok' : 'warn' }}">{{ $l->kesesuaianLabel() }}</span>
            <div>
                <span class="chip {{ in_array($l->status, ['terverifikasi', 'ditindaklanjuti']) ? 'ok' : 'warn' }}">{{ $l->statusLabel() }}</span>
                @if ($l->jawaban)<p class="small jawab">{{ $l->jawaban }}</p>@endif
            </div>
        </article>
    @empty
        <div class="empty"><p class="mute">Belum ada laporan. Jadilah yang pertama mengirim bukti lapangan.</p><a class="btn" href="{{ route('laporan.create') }}">Lapor temuan</a></div>
    @endforelse
</section>
@endsection
