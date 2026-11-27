<?php

namespace App\Http\Controllers\Admin;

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
            'masuk' => Permohonan::query()->where('status', '!=', 'draft')->count(),
            'antrean' => Permohonan::query()->status('diajukan')->count(),
            'menunggu' => Permohonan::query()->status('diverifikasi')->count(),
            'terbit' => SuratTugas::query()->count(),
        ];

        $antrean = Permohonan::query()->status('diajukan')->with('dosen')
            ->orderBy('diajukan_at')->orderBy('id')->limit(5)->get();

        $siapTerbit = Permohonan::query()->status('disetujui')->doesntHave('suratTugas')
            ->with('dosen')->orderBy('diputuskan_at')->limit(5)->get();

        return view('admin.dasbor', [
            'statistik' => $statistik,
            'antrean' => $antrean,
            'siapTerbit' => $siapTerbit,
            'grafik' => Statistik::bulanan(),
        ]);
    }
}
