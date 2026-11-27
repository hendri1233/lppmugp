<?php

namespace App\Services;

use App\Enums\StatusPermohonan;
use App\Models\Permohonan;
use App\Models\TahunAkademik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

/**
 * Filter laporan & statistik. Status "terbit" (bawaan) = rekap surat tugas terbit;
 * status lain = rekap permohonan berdasarkan tanggal pengajuan.
 */
class LaporanQuery
{
    public array $filter;

    public function __construct(Request $request)
    {
        $this->filter = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'tahun_akademik' => ['nullable', 'integer', 'exists:tahun_akademik,id'],
            'jenis' => ['nullable', Rule::in(Permohonan::JENIS)],
            'status' => ['nullable', Rule::in(array_merge(['terbit', 'semua'], array_keys(StatusPermohonan::pilihan())))],
            'prodi' => ['nullable', 'string', 'max:100'],
            'dosen' => ['nullable', 'integer'],
        ], ['sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh sebelum tanggal "dari".']);

        $this->filter['status'] ??= 'terbit';
    }

    public function modeTerbit(): bool
    {
        return $this->filter['status'] === 'terbit';
    }

    /** Rentang tanggal efektif (gabungan tahun akademik dan dari/sampai). */
    public function rentang(): array
    {
        $dari = filled($this->filter['dari'] ?? null) ? Carbon::parse($this->filter['dari']) : null;
        $sampai = filled($this->filter['sampai'] ?? null) ? Carbon::parse($this->filter['sampai']) : null;

        if ($id = $this->filter['tahun_akademik'] ?? null) {
            $ta = TahunAkademik::query()->find($id);
            if ($ta) {
                $dari = $dari ? $dari->max($ta->tanggal_mulai) : $ta->tanggal_mulai;
                $sampai = $sampai ? $sampai->min($ta->tanggal_selesai) : $ta->tanggal_selesai;
            }
        }

        return [$dari, $sampai];
    }

    public function query(): Builder
    {
        [$dari, $sampai] = $this->rentang();
        $f = $this->filter;

        $q = Permohonan::query()->with(['dosen', 'anggota', 'suratTugas'])
            ->where('status', '!=', 'draft')
            ->when($f['jenis'] ?? null, fn ($q, $j) => $q->where('jenis_kegiatan', $j))
            ->when($f['dosen'] ?? null, fn ($q, $d) => $q->where('id_user', $d))
            ->when($f['prodi'] ?? null, fn ($q, $p) => $q->whereHas('dosen', fn ($u) => $u->where('program_studi', $p)));

        if ($this->modeTerbit()) {
            $q->whereHas('suratTugas', function ($s) use ($dari, $sampai) {
                $s->when($dari, fn ($x) => $x->whereDate('tanggal_terbit', '>=', $dari))
                    ->when($sampai, fn ($x) => $x->whereDate('tanggal_terbit', '<=', $sampai));
            })->orderBy(
                \App\Models\SuratTugas::query()->select('tanggal_terbit')->whereColumn('surat_tugas.id_permohonan', 'permohonan.id')->limit(1)
            )->orderBy('id');
        } else {
            $q->when($f['status'] !== 'semua', fn ($x) => $x->where('status', $f['status']))
                ->when($dari, fn ($x) => $x->whereDate('created_at', '>=', $dari))
                ->when($sampai, fn ($x) => $x->whereDate('created_at', '<=', $sampai))
                ->orderBy('created_at');
        }

        return $q;
    }

    /** Statistik ringkas dari hasil filter. */
    public function statistik(Collection $data): array
    {
        $perBulan = $data->groupBy(function (Permohonan $p) {
            $tgl = $this->modeTerbit() && $p->suratTugas ? $p->suratTugas->tanggal_terbit : $p->created_at;

            return $tgl->format('Y-m');
        })->sortKeys()->map->count();

        $lamaProses = $data->filter(fn ($p) => $p->suratTugas)
            ->map(fn ($p) => ($p->diajukan_at ?? $p->created_at)->copy()->startOfDay()->diffInDays($p->suratTugas->tanggal_terbit->copy()->startOfDay()))
            ->filter(fn ($n) => $n >= 0);

        return [
            'total' => $data->count(),
            'penelitian' => $data->where('jenis_kegiatan', 'Penelitian')->count(),
            'pengabdian' => $data->where('jenis_kegiatan', 'Pengabdian')->count(),
            'per_status' => $data->groupBy(fn ($p) => $p->status->label())->map->count(),
            'per_bulan' => $perBulan->mapWithKeys(fn ($n, $ym) => [Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('F Y') => $n]),
            'rata_lama_proses' => $lamaProses->count() ? round($lamaProses->avg(), 1) : null,
        ];
    }

    /** Uraian filter yang aktif untuk judul laporan. */
    public function uraianFilter(): string
    {
        [$dari, $sampai] = $this->rentang();
        $f = $this->filter;
        $bagian = [];
        if ($dari || $sampai) {
            $bagian[] = 'Periode: '.($dari ? tgl_indo($dari) : 'awal').' s.d. '.($sampai ? tgl_indo($sampai) : 'sekarang');
        }
        if ($id = $f['tahun_akademik'] ?? null) {
            $bagian[] = 'Tahun akademik: '.TahunAkademik::query()->find($id)?->nama;
        }
        if ($f['jenis'] ?? null) {
            $bagian[] = 'Jenis: '.$f['jenis'];
        }
        $bagian[] = 'Status: '.match ($f['status']) {
            'terbit' => 'Surat Terbit',
            'semua' => 'Semua status',
            default => StatusPermohonan::labelDari($f['status']),
        };
        if ($f['prodi'] ?? null) {
            $bagian[] = 'Program studi: '.$f['prodi'];
        }

        return implode(' · ', $bagian);
    }
}
