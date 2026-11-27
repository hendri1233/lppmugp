<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Models\SuratTugas;
use App\Services\Statistik;
use Illuminate\View\View;

class DasborController extends Controller
{
    public function __invoke(): View
    {
        $statistik = [
            'menunggu' => Permohonan::query()->status('diverifikasi')->count(),
            'disetujui_bulan_ini' => Permohonan::query()->whereIn('status', ['disetujui'])
                ->whereBetween('diputuskan_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'ditolak' => Permohonan::query()->status('ditolak')->count(),
            'terbit' => SuratTugas::query()->count(),
        ];

        $menunggu = Permohonan::query()->status('diverifikasi')->with('dosen')
            ->orderBy('diverifikasi_at')->limit(5)->get();

        return view('pimpinan.dasbor', [
            'statistik' => $statistik,
            'menunggu' => $menunggu,
            'grafik' => Statistik::bulanan(),
            'perStatus' => Statistik::perStatus(),
        ]);
    }
}
