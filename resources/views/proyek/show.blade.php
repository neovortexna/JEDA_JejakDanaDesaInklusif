@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', $proyek->nama)
@section('content')
<p class="mute small"><a href="{{ route('proyek.index') }}">Proyek</a> / {{ $proyek->bidang->nama }}</p>
<h1 class="h1s">{{ $proyek->nama }}</h1>
<p class="lead">{{ $proyek->deskripsi }}</p>

<div class="detail">
<div class="stack">

    <section class="card">
        <h2>Jejak tahap proyek</h2>
        <ol class="trail">
            @foreach (config('jejakdana.tahap') as $n => $nama)
                @php($tp = $proyek->tahap->firstWhere('tahap', $n))
                @php($status = $tp->status ?? 'belum')
                <li class="{{ $status }}">
                    <div class="tname">Tahap {{ $n }} · {{ $nama }}
                        <span class="mute small">
                            {{ ['selesai' => 'Selesai', 'berjalan' => 'Sedang berjalan', 'belum' => 'Belum dimulai'][$status] }}
                            @if ($tp?->mulai) · {{ $tp->mulai->format('d/m/Y') }}@if ($tp->selesai) – {{ $tp->selesai->format('d/m/Y') }}@endif @endif
                        </span>
                    </div>
                    @if ($n <= $proyek->tahap_aktif)
                        <ul class="docs">
                            @foreach (config("jejakdana.dokumen_wajib.$n") as $jenis)
                                @php($d = $proyek->dokumen->where('tahap', $n)->firstWhere('jenis', $jenis))
                                <li>
                                    @if ($d)
                                        <span class="chip ok">Tersedia</span>
                                        @if ($d->url)<a href="{{ $d->url }}" target="_blank" rel="noopener noreferrer">{{ $jenis }}</a>@else {{ $jenis }} @endif
                                    @else
                                        <span class="chip warn">Belum dipublikasikan</span> {{ $jenis }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>

    <section class="card">
        <div class="split"><h2>Kewajaran harga satuan</h2><span class="chip {{ $proyek->labelClass() }}">
            @if ($proyek->selisihHarga() !== null) {{ $proyek->selisihHarga() > 0 ? '+' : '' }}{{ $proyek->selisihHarga() }}% · @endif{{ $proyek->labelHarga() }}</span></div>
        @if ($proyek->ssh)
            <div class="pair">
                <div><span class="mute small">Harga proyek</span><strong class="big">{{ Fmt::full($proyek->harga_satuan) }} /{{ $proyek->satuan }}</strong></div>
                <div><span class="mute small">Standar satuan harga</span><strong class="big teal">{{ Fmt::full($proyek->ssh->harga) }} /{{ $proyek->ssh->satuan }}</strong></div>
            </div>
            <p class="mute small">Volume {{ rtrim(rtrim(number_format($proyek->volume, 2, ',', '.'), '0'), ',') }} {{ $proyek->satuan }}. Acuan: {{ $proyek->ssh->uraian }} ({{ $proyek->ssh->sumber }}).</p>
        @else
            <p class="mute">Proyek ini berupa paket, jadi tidak dibandingkan per satuan.</p>
        @endif
        <p class="mute small">Label ini sinyal awal untuk diperiksa, bukan vonis. Bisa jadi ada spesifikasi tambahan yang belum dijelaskan pelaksana.</p>
    </section>

    <section class="card">
        <h2>Klaim pelaksana vs bukti warga</h2>
        <div class="vs">
            <div class="box"><span class="mute small">Klaim {{ $proyek->pelaksana->nama }}</span><p>{{ $proyek->klaim ?? 'Belum ada klaim yang dipublikasikan.' }}</p></div>
            <div class="stack">
                @forelse ($bukti as $l)
                    <div class="box {{ $l->kesesuaian === 'tidak_sesuai' ? 'flagbox' : '' }}">
                        <div class="split"><span class="mute small">Bukti warga · {{ $l->pelaporPublik() }}</span><span class="chip {{ $l->kesesuaian === 'sesuai' ? 'ok' : 'warn' }}">{{ $l->kesesuaianLabel() }}</span></div>
                        <p>{{ $l->catatan }}</p>
                        @if ($l->foto)<a href="{{ asset('storage/'.$l->foto) }}" target="_blank" rel="noopener"><img class="foto" src="{{ asset('storage/'.$l->foto) }}" alt="Foto bukti warga" loading="lazy"></a>@endif
                        @if ($l->jawaban)<p class="jawab"><b>Jawaban kelurahan:</b> {{ $l->jawaban }}</p>@endif
                    </div>
                @empty
                    <div class="box"><p class="mute">Belum ada bukti warga yang terverifikasi untuk proyek ini.</p></div>
                @endforelse
                @if ($menunggu > 0)<p class="mute small">{{ $menunggu }} laporan lain sedang menunggu verifikasi.</p>@endif
            </div>
        </div>
    </section>
</div>

<aside class="stack">
    <section class="card">
        <h2>Ringkasan</h2>
        <dl class="kv">
            <dt>Pagu</dt><dd>{{ Fmt::rp($proyek->pagu) }}</dd>
            <dt>Terserap</dt><dd>{{ Fmt::rp($proyek->terserap()) }} ({{ $proyek->persen() }}%)</dd>
            @if ($proyek->retensi() > 0)<dt>Retensi ditahan</dt><dd>{{ Fmt::rp($proyek->retensi()) }}</dd>@endif
            <dt>Pelaksana</dt><dd>{{ $proyek->pelaksana->nama }}</dd>
            <dt>Lokasi</dt><dd>{{ $proyek->lokasi }}</dd>
        </dl>
        <div class="bar" aria-hidden="true"><i style="width: {{ $proyek->persen() }}%"></i></div>
    </section>
    <section class="card">
        <h2>Pembayaran termin</h2>
        @foreach ($proyek->termin as $t)
            <div class="trow">
                <span>{{ $t->keterangan ?? 'Termin '.$t->urutan }}</span>
                <b>{{ Fmt::rp($t->nilai) }}</b>
                <span class="chip {{ $t->status === 'dibayar' ? 'ok' : 'warn' }}">{{ ['dibayar' => 'Dibayar', 'ditahan' => 'Ditahan', 'belum' => 'Belum'][$t->status] }}</span>
            </div>
        @endforeach
    </section>
    <section class="card">
        <h2>Lihat kondisi di lapangan?</h2>
        <p class="mute small">Kirim catatan dan foto untuk proyek ini.</p>
        <a class="btn block" href="{{ route('laporan.create', ['proyek' => $proyek->slug]) }}">Kirim bukti warga</a>
    </section>
</aside>
</div>
@endsection
