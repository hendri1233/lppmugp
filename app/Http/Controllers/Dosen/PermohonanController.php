<?php

namespace App\Http\Controllers\Dosen;

use App\Enums\StatusPermohonan as S;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermohonanRequest;
use App\Models\Permohonan;
use App\Services\PermohonanService;
use App\Services\TransisiTidakSah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermohonanController extends Controller
{
    public function __construct(private PermohonanService $layanan)
    {
    }

    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', Rule::in(array_keys(S::pilihan()))]]);

        $permohonan = Permohonan::query()
            ->where('id_user', $request->user()->id)
            ->with('suratTugas')
            ->cari($request->query('q'))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('dosen.permohonan.index', compact('permohonan'));
    }

    public function create(Request $request): View
    {
        $p = new Permohonan(['jenis_kegiatan' => 'Penelitian']);

        // Ajukan ulang: salin data dari permohonan yang ditolak (milik sendiri)
        if ($idSalin = $request->integer('salin')) {
            $asal = Permohonan::query()->where('id_user', $request->user()->id)->findOrFail($idSalin);
            $p->fill($asal->only(['jenis_kegiatan', 'judul_kegiatan', 'lokasi', 'tujuan']));
            $p->tgl_mulai = $asal->tgl_mulai;
            $p->tgl_selesai = $asal->tgl_selesai;
        }

        return view('dosen.permohonan.form', ['p' => $p, 'disalin' => (bool) $idSalin]);
    }

    public function store(PermohonanRequest $request): RedirectResponse|JsonResponse
    {
        $p = $this->layanan->buat($request->user(), $request->dataKegiatan(), $request->file('proposal'), $request->kirim());

        return $this->selesai($request, route('dosen.permohonan.show', $p), $request->kirim()
            ? 'Permohonan berhasil dikirim.'
            : 'Draf permohonan berhasil disimpan. Anda dapat melengkapinya nanti.');
    }

    public function show(Request $request, Permohonan $permohonan): View
    {
        $this->authorize('view', $permohonan);
        abort_unless($permohonan->id_user === $request->user()->id, 403);

        $permohonan->load(['riwayatStatus.pelaku', 'riwayatBerkas', 'suratTugas', 'dosen']);

        return view('dosen.permohonan.show', ['p' => $permohonan]);
    }

    public function edit(Permohonan $permohonan): View
    {
        $this->authorize('update', $permohonan);

        return view('dosen.permohonan.form', ['p' => $permohonan, 'disalin' => false]);
    }

    public function update(PermohonanRequest $request, Permohonan $permohonan): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $permohonan);

        try {
            DB::transaction(function () use ($request, $permohonan) {
                $permohonan->fill($request->dataKegiatan())->save();

                if ($request->hasFile('proposal')) {
                    $this->layanan->simpanBerkas($permohonan, $request->file('proposal'), $request->user());
                }

                if ($request->kirim()) {
                    $this->layanan->ubahStatus($permohonan, S::Diajukan, $request->user());
                }
            });
        } catch (TransisiTidakSah $e) {
            return back()->withInput()->with('galat', $e->getMessage());
        }

        return $this->selesai($request, route('dosen.permohonan.show', $permohonan),
            $request->kirim() ? 'Permohonan berhasil dikirim.' : 'Perubahan berhasil disimpan.');
    }

    public function destroy(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('cancel', $permohonan);

        try {
            $this->layanan->batalkan($permohonan, $request->user());
        } catch (TransisiTidakSah $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('dosen.permohonan.index')->with('sukses', 'Permohonan berhasil dibatalkan.');
    }
}
