<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DasborController extends Controller
{
    public function __invoke(Request $request): View
    {
        $milik = Permohonan::query()->where('id_user', $request->user()->id);

        $hitung = (clone $milik)->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        $statistik = [
            'total' => $hitung->except('draft')->sum(),
            'diproses' => ($hitung['diajukan'] ?? 0) + ($hitung['diverifikasi'] ?? 0),
            'revisi' => $hitung['revisi'] ?? 0,
            'disetujui' => $hitung['disetujui'] ?? 0,
        ];

        $terbaru = (clone $milik)->with('suratTugas')->latest('updated_at')->limit(5)->get();

        return view('dosen.dasbor', compact('statistik', 'terbaru'));
    }
}
