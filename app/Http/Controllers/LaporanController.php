<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use App\Services\LaporanQuery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Laporan dan rekap (Admin & Pimpinan). */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $lq = new LaporanQuery($request);
        $semua = $lq->query()->get();

        $halaman = new \Illuminate\Pagination\LengthAwarePaginator(
            $semua->forPage($request->integer('page', 1), $this->perHalaman($request))->values(),
            $semua->count(),
            $this->perHalaman($request),
            $request->integer('page', 1),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('laporan.index', [
            'data' => $halaman,
            'stat' => $lq->statistik($semua),
            'lq' => $lq,
            'prefix' => $request->user()->role,
            'daftarTahun' => TahunAkademik::query()->orderByDesc('tanggal_mulai')->get(),
            'daftarProdi' => ProgramStudi::query()->orderBy('nama')->pluck('nama'),
            'daftarDosen' => User::query()->where('role', 'dosen')->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']),
        ]);
    }

    public function pdf(Request $request): Response
    {
        $lq = new LaporanQuery($request);
        $data = $lq->query()->get();

        return Pdf::loadView('pdf.laporan', ['data' => $data, 'stat' => $lq->statistik($data), 'lq' => $lq])
            ->setPaper('a4', 'landscape')
            ->download('laporan-surat-tugas-'.now()->format('Ymd-His').'.pdf');
    }

    public function excel(Request $request): BinaryFileResponse
    {
        $lq = new LaporanQuery($request);

        return Excel::download(new LaporanExport($lq->query()->get(), $lq), 'laporan-surat-tugas-'.now()->format('Ymd-His').'.xlsx');
    }

    public function cetak(Request $request): View
    {
        $lq = new LaporanQuery($request);
        $data = $lq->query()->get();

        return view('laporan.cetak', ['data' => $data, 'stat' => $lq->statistik($data), 'lq' => $lq]);
    }
}
