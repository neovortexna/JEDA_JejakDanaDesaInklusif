@extends('layouts.app')
@section('title', 'Metodologi')
@section('content')
<h1 class="h1s">Dari mana data ini?</h1>
<div class="grid3">
    <section class="card"><span class="chip ok">Riil</span><h2>Wilayah</h2>
        <p class="mute">Nama kelurahan, kecamatan, alamat kantor, dan nama lingkungan mengacu sumber publik. Titik koordinat proyek masih perlu diverifikasi di peta.</p></section>
    <section class="card"><span class="chip ok">Rujukan resmi</span><h2>Regulasi</h2>
        <p class="mute">Dana Kelurahan Rp200 juta per kelurahan untuk TA 2026 (KMK 366/2025). Bidang sarana prasarana dan pemberdayaan mengacu Permendagri 130/2018.</p></section>
    <section class="card"><span class="chip warn">Simulasi</span><h2>Angka proyek</h2>
        <p class="mute">Pagu bidang, RAB, harga satuan, pelaksana, termin, dan laporan warga disusun untuk menguji fitur. Bukan data resmi kelurahan.</p></section>
</div>
<section class="card">
    <h2>Cara membaca label harga</h2>
    <div class="trow plain"><span class="chip ok">Wajar</span><span>Selisih dengan standar {{ config('jejakdana.ambang_wajar') }}% atau kurang</span></div>
    <div class="trow plain"><span class="chip warn">Perhatian</span><span>Selisih di atas {{ config('jejakdana.ambang_wajar') }}% sampai {{ config('jejakdana.ambang_perhatian') }}%</span></div>
    <div class="trow plain"><span class="chip warn">Perlu Tinjauan</span><span>Selisih di atas {{ config('jejakdana.ambang_perhatian') }}%. Ini sinyal awal untuk diperiksa, bukan vonis.</span></div>
</section>
<section class="card">
    <h2>Aturan tahap proyek</h2>
    <p class="mute">Sebuah proyek hanya bisa pindah ke tahap berikutnya setelah dokumen wajib tahap itu dipublikasikan. Dokumen yang belum ada ditandai "Belum dipublikasikan" agar warga tahu.</p>
    @foreach (config('jejakdana.dokumen_wajib') as $n => $docs)
        <div class="trow plain"><b>Tahap {{ $n }} · {{ config('jejakdana.tahap')[$n] }}</b><span>{{ implode(', ', $docs) }}</span></div>
    @endforeach
</section>
@endsection
