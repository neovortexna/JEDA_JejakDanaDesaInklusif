<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Proyek;

class BerandaController extends Controller
{
    public function index()
    {
        $bidang = Bidang::orderBy('id')->get();
        $pagu = (int) $bidang->sum('pagu');
        $real = (int) $bidang->sum('realisasi');

        $proyek = Proyek::with(['ssh', 'bidang'])
            ->withSum(['termin as terserap' => fn ($q) => $q->where('status', 'dibayar')], 'nilai')
            ->withCount(['laporan as tidak_sesuai' => fn ($q) => $q->terbukti()->where('kesesuaian', 'tidak_sesuai')])
            ->get();

        $perhatian = $proyek
            ->filter(fn ($p) => $p->labelHarga() === 'Perlu Tinjauan' || $p->tidak_sesuai > 0)
            ->values();

        $perTahap = $proyek->groupBy('tahap_aktif')->map->count();

        return view('beranda', compact('bidang', 'pagu', 'real', 'proyek', 'perhatian', 'perTahap'));
    }
}
