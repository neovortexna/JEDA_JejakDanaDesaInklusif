@extends('layouts.app')
@section('title', 'Peta proyek')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush
@section('content')
<h1 class="h1s">Peta sebaran proyek</h1>
<div class="mapwrap">
    <div id="peta" class="peta" role="application" aria-label="Peta proyek Kelurahan {{ config('jejakdana.kelurahan') }}"></div>
    <aside class="card">
        <h2>Daftar proyek</h2>
        <p class="mute small">Warna pin menunjukkan tahap: abu = rencana, hijau = fisik, biru tua = uji publik.</p>
        @foreach ($titik as $t)
            <a class="trow plain" href="{{ $t['url'] }}"><b>{{ $t['no'] }}</b><span>{{ $t['nama'] }}</span></a>
        @endforeach
        <p class="mute small">Titik koordinat masih perlu dicek ulang di peta sebelum dipakai sebagai data resmi.</p>
    </aside>
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    const titik = @json($titik);
    const map = L.map('peta').setView([-8.1735, 113.7180], 16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = [];
    titik.forEach(t => {
        const icon = L.divIcon({className: '', html: '<span class="pin t' + t.tahap + '">' + t.no + '</span>', iconSize: [34, 34], iconAnchor: [17, 17]});
        const box = document.createElement('div');
        const nama = document.createElement('strong'); nama.textContent = t.nama;
        const info = document.createElement('div'); info.textContent = 'Tahap ' + t.tahap + ' · Terserap ' + t.persen + '% · Harga: ' + t.harga;
        const a = document.createElement('a'); a.href = t.url; a.textContent = 'Lihat detail proyek';
        box.append(nama, info, a);
        L.marker([t.lat, t.lng], {icon, title: t.nama}).addTo(map).bindPopup(box);
        bounds.push([t.lat, t.lng]);
    });
    if (bounds.length > 1) map.fitBounds(bounds, {padding: [40, 40]});
</script>
@endpush
