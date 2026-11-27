<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPermohonan as S;
use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Services\PermohonanService;
use App\Services\TransisiTidakSah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function __construct(private PermohonanService $layanan)
    {
    }

    /** Antrean verifikasi: status diajukan, terlama dahulu. */
    public function index(Request $request): View
    {
        $request->validate(['jenis' => ['nullable', Rule::in(Permohonan::JENIS)]]);

        $permohonan = Permohonan::query()->status(S::Diajukan)->with('dosen')
            ->cari($request->query('q'))
            ->when($request->query('jenis'), fn ($q, $j) => $q->where('jenis_kegiatan', $j))
            ->orderBy('diajukan_at')->orderBy('id')
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('admin.verifikasi.index', compact('permohonan'));
    }

    public function show(Permohonan $permohonan): View
    {
        $permohonan->load(['dosen', 'anggota', 'riwayatStatus.pelaku', 'riwayatBerkas', 'suratTugas']);

        return view('admin.verifikasi.show', ['p' => $permohonan]);
    }

    public function revisi(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $data = $request->validate(
            ['catatan_revisi' => ['required', 'string', 'min:10', 'max:2000']],
            [
                'catatan_revisi.required' => 'Catatan revisi wajib diisi agar dosen tahu apa yang harus diperbaiki.',
                'catatan_revisi.min' => 'Catatan revisi minimal 10 karakter. Jelaskan bagian yang perlu diperbaiki.',
            ]
        );

        try {
            $this->layanan->ubahStatus($permohonan, S::Revisi, $request->user(), $data['catatan_revisi']);
        } catch (TransisiTidakSah $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('admin.verifikasi.index')->with('sukses', 'Catatan revisi telah dikirim ke dosen.');
    }

    public function teruskan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $data = $request->validate(['catatan_verifikasi' => ['nullable', 'string', 'max:2000']], [], ['catatan_verifikasi' => 'catatan untuk Pimpinan']);

        try {
            $this->layanan->ubahStatus($permohonan, S::Diverifikasi, $request->user(), $data['catatan_verifikasi'] ?? null);
        } catch (TransisiTidakSah $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('admin.verifikasi.index')->with('sukses', 'Permohonan telah diverifikasi dan diteruskan ke Pimpinan.');
    }
}
