<?php

namespace App\Http\Controllers\Pimpinan;

use App\Enums\StatusPermohonan as S;
use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Services\PermohonanService;
use App\Services\TransisiTidakSah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    public function __construct(private PermohonanService $layanan)
    {
    }

    public function index(Request $request): View
    {
        $permohonan = Permohonan::query()->status(S::Diverifikasi)->with('dosen')
            ->cari($request->query('q'))
            ->orderBy('diverifikasi_at')->orderBy('id')
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('pimpinan.persetujuan.index', compact('permohonan'));
    }

    public function show(Permohonan $permohonan): View
    {
        $permohonan->load(['dosen', 'anggota', 'verifikator', 'riwayatStatus.pelaku', 'riwayatBerkas', 'suratTugas']);

        return view('pimpinan.persetujuan.show', ['p' => $permohonan]);
    }

    public function setujui(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:1000']]);

        try {
            $this->layanan->ubahStatus($permohonan, S::Disetujui, $request->user(), $request->input('catatan'));
        } catch (TransisiTidakSah $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('pimpinan.persetujuan.index')->with('sukses', 'Permohonan disetujui. Admin LPPM akan menerbitkan surat tugas.');
    }

    public function tolak(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $data = $request->validate(
            ['alasan_penolakan' => ['required', 'string', 'min:10', 'max:2000']],
            [
                'alasan_penolakan.required' => 'Alasan penolakan wajib diisi agar dosen memahami keputusan ini.',
                'alasan_penolakan.min' => 'Alasan penolakan minimal 10 karakter.',
            ]
        );

        try {
            $this->layanan->ubahStatus($permohonan, S::Ditolak, $request->user(), $data['alasan_penolakan']);
        } catch (TransisiTidakSah $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('pimpinan.persetujuan.index')->with('sukses', 'Permohonan ditolak. Dosen telah menerima alasan penolakan.');
    }

    /** Setujui beberapa permohonan sekaligus. */
    public function massal(Request $request): RedirectResponse
    {
        $data = $request->validate(
            ['pilih' => ['required', 'array', 'min:1'], 'pilih.*' => ['integer']],
            ['pilih.required' => 'Centang minimal satu permohonan yang akan disetujui.']
        );

        $berhasil = 0;
        foreach (Permohonan::query()->whereIn('id', $data['pilih'])->status(S::Diverifikasi)->get() as $p) {
            try {
                $this->layanan->ubahStatus($p, S::Disetujui, $request->user(), 'Disetujui melalui persetujuan massal.');
                $berhasil++;
            } catch (TransisiTidakSah) {
                // lewati yang statusnya sudah berubah
            }
        }

        return back()->with('sukses', "{$berhasil} permohonan berhasil disetujui.");
    }
}
