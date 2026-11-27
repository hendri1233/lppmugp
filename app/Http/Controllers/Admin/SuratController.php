<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPermohonan as S;
use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Services\SuratService;
use App\Services\TransisiTidakSah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** Penerbitan surat tugas oleh Admin. */
class SuratController extends Controller
{
    public function __construct(private SuratService $layanan)
    {
    }

    public function form(Permohonan $permohonan): View|RedirectResponse
    {
        if ($permohonan->suratTugas) {
            return redirect()->route('admin.surat.sukses', $permohonan);
        }
        if ($permohonan->status !== S::Disetujui) {
            return redirect()->route('admin.permohonan.show', $permohonan)
                ->with('galat', 'Surat hanya dapat diterbitkan untuk permohonan yang sudah disetujui Pimpinan.');
        }

        $permohonan->load(['dosen', 'anggota']);

        return view('admin.surat.terbitkan', [
            'p' => $permohonan,
            'usulan' => $this->layanan->usulanNomor(now()),
        ]);
    }

    /** Pratinjau PDF (belum disimpan, diberi tanda air PRATINJAU). */
    public function pratinjau(Request $request, Permohonan $permohonan): Response
    {
        abort_unless($permohonan->status === S::Disetujui, 404);

        try {
            $tanggal = Carbon::parse($request->query('tanggal', now()->toDateString()));
        } catch (\Throwable) {
            $tanggal = now();
        }
        $nomor = mb_substr((string) $request->query('nomor', ''), 0, 60) ?: $this->layanan->usulanNomor($tanggal);

        return $this->layanan->buatPdf($permohonan->load(['dosen', 'anggota']), $nomor, $tanggal, null)->stream('pratinjau-surat-tugas.pdf');
    }

    public function terbitkan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $data = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:60', 'regex:/^[0-9A-Za-z.\/\-\s]+$/'],
            'tanggal_terbit' => ['required', 'date', 'before_or_equal:'.now()->addDays(30)->toDateString()],
            'nomor_diubah' => ['nullable', 'boolean'],
        ], [
            'nomor_surat.regex' => 'Nomor surat hanya boleh berisi huruf, angka, titik, garis miring, dan tanda hubung.',
            'tanggal_terbit.before_or_equal' => 'Tanggal terbit terlalu jauh ke depan.',
        ], ['nomor_surat' => 'nomor surat', 'tanggal_terbit' => 'tanggal terbit']);

        // Nomor tidak diubah admin => dibuat otomatis di dalam transaksi berkunci (anti ganda)
        $manual = $request->boolean('nomor_diubah') ? $data['nomor_surat'] : null;

        try {
            $this->layanan->terbitkan($permohonan, $request->user(), Carbon::parse($data['tanggal_terbit']), $manual);
        } catch (TransisiTidakSah $e) {
            return back()->withInput()->with('galat', $e->getMessage());
        }

        return redirect()->route('admin.surat.sukses', $permohonan)->with('sukses', 'Surat tugas berhasil diterbitkan.');
    }

    public function sukses(Permohonan $permohonan): View|RedirectResponse
    {
        $permohonan->load(['dosen', 'anggota', 'suratTugas']);
        if (! $permohonan->suratTugas) {
            return redirect()->route('admin.surat.terbitkan', $permohonan);
        }

        return view('admin.surat.sukses', ['p' => $permohonan, 's' => $permohonan->suratTugas]);
    }
}
