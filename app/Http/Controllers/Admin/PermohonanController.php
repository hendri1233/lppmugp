<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPermohonan as S;
use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Daftar seluruh permohonan (Admin) dan detail baca-saja (Admin & Pimpinan). */
class PermohonanController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'status' => ['nullable', Rule::in(array_keys(S::pilihan()))],
            'jenis' => ['nullable', Rule::in(Permohonan::JENIS)],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'dosen' => ['nullable', 'integer'],
        ], ['sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh sebelum tanggal "dari".']);

        $permohonan = Permohonan::query()->with(['dosen', 'suratTugas'])
            ->cari($request->query('q'))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('jenis'), fn ($q, $j) => $q->where('jenis_kegiatan', $j))
            ->when($request->query('dari'), fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->query('sampai'), fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($request->query('dosen'), fn ($q, $d) => $q->where('id_user', $d))
            ->latest()
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        $daftarDosen = User::query()->where('role', 'dosen')->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);

        return view('admin.permohonan.index', compact('permohonan', 'daftarDosen'));
    }

    public function show(Permohonan $permohonan): View
    {
        $permohonan->load(['dosen', 'anggota', 'verifikator', 'penyetuju', 'riwayatStatus.pelaku', 'riwayatBerkas', 'suratTugas']);

        return view('admin.permohonan.show', ['p' => $permohonan]);
    }
}
