<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\RiwayatBerkas;
use App\Services\SuratService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Akses berkas privat (proposal & surat) dengan pemeriksaan otorisasi. */
class BerkasController extends Controller
{
    public function proposal(Request $request, Permohonan $permohonan): BinaryFileResponse
    {
        $this->authorize('view', $permohonan);
        abort_unless($permohonan->file_proposal && Storage::disk('local')->exists($permohonan->file_proposal), 404, 'Berkas proposal tidak ditemukan.');

        return $this->kirim(Storage::disk('local')->path($permohonan->file_proposal), $permohonan->nama_file_asli ?? 'proposal.pdf', $request->boolean('unduh'));
    }

    public function proposalVersi(Request $request, RiwayatBerkas $riwayatBerkas): BinaryFileResponse
    {
        $permohonan = Permohonan::withTrashed()->findOrFail($riwayatBerkas->id_permohonan);
        $this->authorize('view', $permohonan);
        abort_unless(Storage::disk('local')->exists($riwayatBerkas->file_path), 404, 'Berkas tidak ditemukan.');

        return $this->kirim(Storage::disk('local')->path($riwayatBerkas->file_path), $riwayatBerkas->nama_file_asli, $request->boolean('unduh'));
    }

    public function surat(Request $request, Permohonan $permohonan, SuratService $layanan): BinaryFileResponse
    {
        $this->authorize('unduhSurat', $permohonan);
        $surat = $permohonan->suratTugas;
        abort_unless($surat, 404, 'Surat tugas belum diterbitkan.');

        $nama = 'Surat Tugas '.Str::slug(str_replace('/', '-', $surat->nomor_surat)).'.pdf';

        return $this->kirim($layanan->pastikanBerkas($surat), $nama, ! $request->boolean('lihat'));
    }

    private function kirim(string $path, string $nama, bool $unduh): BinaryFileResponse
    {
        $nama = Str::ascii($nama);
        $resp = response()->file($path, ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store']);
        $resp->setContentDisposition($unduh ? 'attachment' : 'inline', $nama, 'berkas.pdf');

        return $resp;
    }
}
