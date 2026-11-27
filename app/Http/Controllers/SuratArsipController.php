<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\SuratTugas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Arsip surat tugas terbit (Admin: "Surat Tugas Terbit", Pimpinan: "Arsip Surat"). */
class SuratArsipController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'jenis' => ['nullable', Rule::in(Permohonan::JENIS)],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], ['sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh sebelum tanggal "dari".']);

        $kata = $request->query('q');

        $surat = SuratTugas::query()->with('permohonan.dosen')
            ->when(filled($kata), fn ($q) => $q->where(function ($w) use ($kata) {
                $w->where('nomor_surat', 'like', "%{$kata}%")
                    ->orWhereHas('permohonan', fn ($p) => $p->withTrashed()->cari($kata));
            }))
            ->when($request->query('jenis'), fn ($q, $j) => $q->whereHas('permohonan', fn ($p) => $p->withTrashed()->where('jenis_kegiatan', $j)))
            ->when($request->query('dari'), fn ($q, $d) => $q->whereDate('tanggal_terbit', '>=', $d))
            ->when($request->query('sampai'), fn ($q, $d) => $q->whereDate('tanggal_terbit', '<=', $d))
            ->orderByDesc('tanggal_terbit')->orderByDesc('nomor_urut')
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('bersama.arsip-surat', [
            'surat' => $surat,
            'judul' => $request->user()->isAdmin() ? 'Surat Tugas Terbit' : 'Arsip Surat',
            'ruteIni' => $request->user()->isAdmin() ? 'admin.surat.index' : 'pimpinan.arsip',
        ]);
    }
}
