<?php

namespace App\Exports;

use App\Services\LaporanQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Ekspor rekap laporan ke Excel (.xlsx). */
class LaporanExport implements FromView, ShouldAutoSize, WithTitle, WithStyles
{
    public function __construct(private Collection $data, private LaporanQuery $lq)
    {
    }

    public function view(): View
    {
        return view('laporan.excel', ['data' => $this->data, 'lq' => $this->lq]);
    }

    public function title(): string
    {
        return 'Rekap Surat Tugas';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true]],
        ];
    }
}
