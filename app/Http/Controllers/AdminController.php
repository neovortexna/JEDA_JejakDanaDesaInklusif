<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Laporan;
use App\Models\Proyek;
use App\Models\Tahap;
use App\Models\Termin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $kunci = (string) config('jejakdana.admin_password');
        $input = (string) $request->input('password');

        if ($kunci !== '' && hash_equals($kunci, $input)) {
            $request->session()->regenerate();
            $request->session()->put('jejak_admin', true);

            return redirect()->route('admin.index');
        }

        return back()->withErrors(['password' => 'Kata sandi salah, atau ADMIN_PASSWORD belum diisi di berkas .env.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('jejak_admin');
        $request->session()->regenerate();

        return redirect()->route('beranda');
    }

    public function index()
    {
        return view('admin.index', [
            'proyek' => Proyek::with('pelaksana')->orderBy('id')->get(),
            'menunggu' => Laporan::where('status', 'menunggu')->count(),
        ]);
    }

    public function laporan(Request $request)
    {
        $status = $request->query('status');

        return view('admin.laporan', [
            'laporan' => Laporan::with('proyek')
                ->when(in_array($status, Laporan::STATUS, true), fn ($q) => $q->where('status', $status))
                ->latest()->get(),
            'status' => $status,
        ]);
    }

    public function laporanUpdate(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', Laporan::STATUS),
            'jawaban' => 'nullable|string|max:1000',
        ]);

        if ($data['status'] === 'ditindaklanjuti' && blank($data['jawaban'] ?? null)) {
            return back()->withErrors(['jawaban' => 'Tulis jawaban kelurahan sebelum menandai Ditindaklanjuti.']);
        }

        $laporan->update([
            'status' => $data['status'],
            'jawaban' => $data['jawaban'] ?? null,
            'dijawab_at' => filled($data['jawaban'] ?? null) ? now() : null,
        ]);

        return back()->with('ok', 'Laporan '.$laporan->kode.' diperbarui.');
    }

    public function proyek(Proyek $proyek)
    {
        $proyek->load(['tahap', 'dokumen', 'termin', 'pelaksana']);

        return view('admin.proyek', compact('proyek'));
    }

    public function dokumenStore(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'tahap' => 'required|integer|between:1,4',
            'jenis' => 'required|string|max:80',
            'url' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i'],
        ], ['url.regex' => 'Tautan harus diawali http:// atau https://.']);

        if (! in_array($data['jenis'], config("jejakdana.dokumen_wajib.{$data['tahap']}", []), true)) {
            return back()->withErrors(['jenis' => 'Jenis dokumen tidak sesuai dengan tahap yang dipilih.'])->withInput();
        }

        Dokumen::updateOrCreate(
            ['proyek_id' => $proyek->id, 'tahap' => $data['tahap'], 'jenis' => $data['jenis']],
            ['url' => $data['url'] ?? null]
        );

        return back()->with('ok', 'Dokumen dipublikasikan.');
    }

    public function terminStore(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'nilai' => 'required|integer|min:1|max:'.$proyek->pagu,
            'status' => 'required|in:dibayar,ditahan,belum',
            'tanggal' => 'nullable|date',
            'keterangan' => 'nullable|string|max:120',
        ]);

        $total = (int) $proyek->termin()->sum('nilai');
        if ($total + $data['nilai'] > $proyek->pagu) {
            return back()->withErrors(['nilai' => 'Jumlah seluruh termin tidak boleh melebihi pagu proyek.'])->withInput();
        }

        Termin::create($data + [
            'proyek_id' => $proyek->id,
            'urutan' => (int) $proyek->termin()->max('urutan') + 1,
        ]);

        return back()->with('ok', 'Termin ditambahkan. Dana terserap proyek ikut berubah bila statusnya Dibayar.');
    }

    public function tahapMaju(Proyek $proyek)
    {
        $t = $proyek->tahap_aktif;
        if ($t >= 4) {
            return back()->withErrors(['tahap' => 'Proyek sudah berada di tahap terakhir.']);
        }

        $proyek->load('dokumen');
        if (! $proyek->dokumenLengkap($t)) {
            return back()->withErrors(['tahap' => "Dokumen wajib Tahap {$t} belum lengkap, jadi proyek belum bisa maju."]);
        }

        DB::transaction(function () use ($proyek, $t) {
            Tahap::updateOrCreate(['proyek_id' => $proyek->id, 'tahap' => $t], ['status' => 'selesai', 'selesai' => now()]);
            Tahap::updateOrCreate(['proyek_id' => $proyek->id, 'tahap' => $t + 1], ['status' => 'berjalan', 'mulai' => now()]);
            $proyek->update(['tahap_aktif' => $t + 1]);
        });

        return back()->with('ok', 'Proyek maju ke Tahap '.($t + 1).'.');
    }
}
