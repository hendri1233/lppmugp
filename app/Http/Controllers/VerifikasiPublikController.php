<?php

namespace App\Http\Controllers;

use App\Models\SuratTugas;
use Illuminate\Http\Response;

/** Halaman publik verifikasi keaslian surat (tujuan QR code). */
class VerifikasiPublikController extends Controller
{
    public function __invoke(string $kode): Response
    {
        $surat = preg_match('/^[a-f0-9]{32}$/', $kode)
            ? SuratTugas::query()->with(['permohonan.dosen', 'permohonan.anggota'])->where('kode_verifikasi', $kode)->first()
            : null;

        return response()->view('publik.verifikasi', ['surat' => $surat], $surat ? 200 : 404);
    }
}
