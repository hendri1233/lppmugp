<?php

namespace App\Http\Controllers\Dosen;

use App\Enums\StatusPermohonan as S;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermohonanRequest;
use App\Models\Permohonan;
use App\Models\User;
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
            ->milikAtauAnggota($request->user())
            ->with(['suratTugas', 'dosen'])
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
        $anggota = collect();

        // Ajukan ulang: salin data (termasuk anggota tim) dari permohonan yang ditolak (milik sendiri)
        if ($idSalin = $request->integer('salin')) {
            $asal = Permohonan::query()->where('id_user', $request->user()->id)->with('anggota')->findOrFail($idSalin);
            $p->fill($asal->only(['jenis_kegiatan', 'judul_kegiatan', 'lokasi', 'tujuan']));
            $p->tgl_mulai = $asal->tgl_mulai;
            $p->tgl_selesai = $asal->tgl_selesai;
            $anggota = $asal->anggota;
        }

        return view('dosen.permohonan.form', $this->dataForm($request, $p, $anggota, (bool) $idSalin));
    }

    /** Data untuk formulir: daftar dosen terdaftar (pilihan anggota) dan anggota awal. */
    private function dataForm(Request $request, Permohonan $p, $anggota, bool $disalin): array
    {
        $daftarDosen = User::query()->where('role', 'dosen')->where('aktif', true)
            ->whereKeyNot($request->user()->id)->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nidn', 'program_studi'])
            ->map(fn ($u) => ['id' => $u->id, 'nama' => $u->nama_lengkap, 'nidn' => $u->nidn, 'prodi' => $u->program_studi])
            ->values();

        $anggotaAwal = collect($anggota)->map(fn ($a) => [
            'id_user' => $a->id_user, 'nama' => $a->nama, 'nidn' => $a->nidn, 'program_studi' => $a->program_studi,
        ])->values();

        return ['p' => $p, 'disalin' => $disalin, 'daftarDosen' => $daftarDosen, 'anggotaAwal' => $anggotaAwal];
    }

    public function store(PermohonanRequest $request): RedirectResponse|JsonResponse
    {
        $p = $this->layanan->buat($request->user(), $request->dataKegiatan(), $request->file('proposal'), $request->kirim(), $request->dataAnggota());

        return $this->selesai($request, route('dosen.permohonan.show', $p), $request->kirim()
            ? 'Permohonan berhasil dikirim.'
            : 'Draf permohonan berhasil disimpan. Anda dapat melengkapinya nanti.');
    }

    public function show(Request $request, Permohonan $permohonan): View
    {
        // Pemilik atau anggota tim terdaftar (dicek di PermohonanPolicy::view)
        $this->authorize('view', $permohonan);

        $permohonan->load(['riwayatStatus.pelaku', 'riwayatBerkas', 'suratTugas', 'dosen', 'anggota']);

        return view('dosen.permohonan.show', [
            'p' => $permohonan,
            'sebagaiAnggota' => $permohonan->id_user !== $request->user()->id,
        ]);
    }

    public function edit(Request $request, Permohonan $permohonan): View
    {
        $this->authorize('update', $permohonan);

        return view('dosen.permohonan.form', $this->dataForm($request, $permohonan, $permohonan->anggota, false));
    }

    public function update(PermohonanRequest $request, Permohonan $permohonan): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $permohonan);

        try {
            DB::transaction(function () use ($request, $permohonan) {
                $permohonan->fill($request->dataKegiatan())->save();
                $this->layanan->simpanAnggota($permohonan, $request->dataAnggota());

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
