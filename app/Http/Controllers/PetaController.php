<?php

namespace App\Http\Controllers;

use App\Models\Proyek;

class PetaController extends Controller
{
    public function __invoke()
    {
        $proyek = Proyek::with(['ssh'])
            ->withSum(['termin as terserap' => fn ($q) => $q->where('status', 'dibayar')], 'nilai')
            ->orderBy('id')->get();

        $titik = $proyek->filter(fn ($p) => $p->lat && $p->lng)->values()->map(fn ($p, $i) => [
            'no' => $i + 1,
            'nama' => $p->nama,
            'lat' => $p->lat,
            'lng' => $p->lng,
            'tahap' => $p->tahap_aktif,
            'persen' => $p->persen(),
            'harga' => $p->labelHarga(),
            'url' => route('proyek.show', $p),
        ]);

        return view('peta', compact('proyek', 'titik'));
    }
}
