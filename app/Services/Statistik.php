<?php

namespace App\Services;

use App\Models\Permohonan;
use App\Models\SuratTugas;
use Illuminate\Support\Carbon;

/** Data ringkas untuk grafik dasbor. */
class Statistik
{
    /** 12 bulan terakhir: label + jumlah diajukan + jumlah surat terbit. */
    public static function bulanan(int $jumlahBulan = 12): array
    {
        $awal = now()->startOfMonth()->subMonths($jumlahBulan - 1);
        $bulan = collect(range(0, $jumlahBulan - 1))->map(fn ($i) => $awal->copy()->addMonths($i));

        $diajukan = Permohonan::withTrashed()
            ->where('status', '!=', 'draft')
            ->where('created_at', '>=', $awal)
            ->get(['created_at'])
            ->countBy(fn ($p) => $p->created_at->format('Y-m'));

        $terbit = SuratTugas::query()
            ->where('tanggal_terbit', '>=', $awal->toDateString())
            ->get(['tanggal_terbit'])
            ->countBy(fn ($s) => $s->tanggal_terbit->format('Y-m'));

        return [
            'label' => $bulan->map(fn (Carbon $b) => $b->locale('id')->translatedFormat('M Y'))->all(),
            'diajukan' => $bulan->map(fn ($b) => $diajukan[$b->format('Y-m')] ?? 0)->all(),
            'terbit' => $bulan->map(fn ($b) => $terbit[$b->format('Y-m')] ?? 0)->all(),
        ];
    }

    /** Jumlah permohonan per status (untuk grafik donat). */
    public static function perStatus(): array
    {
        $hitung = Permohonan::query()->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');
        $hasil = [];
        foreach (\App\Enums\StatusPermohonan::cases() as $s) {
            $hasil[$s->label()] = (int) ($hitung[$s->value] ?? 0);
        }

        return $hasil;
    }
}
