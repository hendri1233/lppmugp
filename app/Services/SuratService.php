<?php

namespace App\Services;

use App\Enums\StatusPermohonan as S;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\Permohonan;
use App\Models\SuratTugas;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Penomoran dan penerbitan Surat Tugas (PDF + QR verifikasi).
 */
class SuratService
{
    public function __construct(private PermohonanService $permohonan)
    {
    }

    public function formatNomor(int $urut, Carbon $tanggal): string
    {
        $prefiks = trim((string) Pengaturan::ambil('prefiks_nomor', 'LPPM-UGP/ST'), '/');

        return sprintf('%03d/%s/%s/%d', $urut, $prefiks, bulan_romawi((int) $tanggal->month), $tanggal->year);
    }

    private function kunciTahun(int $tahun): string
    {
        return 'surat-'.$tahun;
    }

    /** Nomor urut berikutnya untuk tahun tertentu (reset tiap tahun). */
    private function urutBerikutnya(int $tahun, int $nilaiPenghitung): int
    {
        $maksTerpakai = (int) SuratTugas::query()->where('tahun', $tahun)->max('nomor_urut');

        return max($nilaiPenghitung, $maksTerpakai) + 1;
    }

    /** Usulan nomor untuk ditampilkan di form (belum dipesan). */
    public function usulanNomor(Carbon $tanggal): string
    {
        $urut = $this->urutBerikutnya($tanggal->year, Penghitung::intip($this->kunciTahun($tanggal->year)));

        return $this->formatNomor($urut, $tanggal);
    }

    /**
     * Terbitkan surat secara atomik dan idempoten.
     *
     * @param  string|null  $nomorManual  Nomor yang diketik admin; null = otomatis.
     *
     * @throws TransisiTidakSah
     */
    public function terbitkan(Permohonan $p, User $admin, Carbon $tanggal, ?string $nomorManual = null): SuratTugas
    {
        $surat = DB::transaction(function () use ($p, $admin, $tanggal, $nomorManual) {
            $p = Permohonan::query()->lockForUpdate()->findOrFail($p->id);

            // Idempoten: jika sudah terbit, kembalikan surat yang ada
            if ($ada = SuratTugas::query()->where('id_permohonan', $p->id)->first()) {
                return $ada;
            }
            if ($p->status !== S::Disetujui) {
                throw new TransisiTidakSah('Surat hanya dapat diterbitkan untuk permohonan yang sudah disetujui Pimpinan.');
            }

            $tahun = $tanggal->year;
            $kunci = $this->kunciTahun($tahun);
            $nilai = Penghitung::kunci($kunci); // mengunci baris penghitung tahun ini
            $urutOtomatis = $this->urutBerikutnya($tahun, $nilai);

            if (filled($nomorManual)) {
                $nomor = trim($nomorManual);
                if (SuratTugas::query()->where('nomor_surat', $nomor)->exists()) {
                    throw new TransisiTidakSah("Nomor surat \"{$nomor}\" sudah digunakan. Gunakan nomor lain.");
                }
                $urut = preg_match('/^(\d+)/', $nomor, $m) ? (int) $m[1] : $urutOtomatis;
            } else {
                $urut = $urutOtomatis;
                $nomor = $this->formatNomor($urut, $tanggal);
            }

            Penghitung::setel($kunci, max($nilai, $urut));

            $kode = bin2hex(random_bytes(16));
            $path = sprintf('surat/%d/ST-%s.pdf', $tahun, $kode);

            $surat = SuratTugas::query()->create([
                'id_permohonan' => $p->id,
                'nomor_surat' => $nomor,
                'nomor_urut' => $urut,
                'tahun' => $tahun,
                'tanggal_terbit' => $tanggal->toDateString(),
                'kode_verifikasi' => $kode,
                'file_surat' => $path,
                'diterbitkan_oleh' => $admin->id,
            ]);

            $pdf = $this->buatPdf($p->load(['dosen', 'anggota']), $nomor, $tanggal, route('verifikasi.publik', $kode));
            Storage::disk('local')->put($path, $pdf->output());

            $this->permohonan->catatRiwayat($p, $admin, S::Disetujui->value, 'terbit', "Surat tugas terbit dengan nomor {$nomor}.");

            DB::afterCommit(function () use ($p, $nomor) {
                Notifier::kirim($p->dosen, 'Surat tugas telah terbit',
                    "Surat tugas Anda nomor {$nomor} telah terbit. Silakan unduh.",
                    route('dosen.permohonan.show', $p));
                // Anggota tim yang terdaftar juga diberi tahu
                $anggota = User::query()->whereIn('id', $p->anggota()->whereNotNull('id_user')->pluck('id_user'))
                    ->whereKeyNot($p->id_user)->get();
                if ($anggota->isNotEmpty()) {
                    Notifier::kirim($anggota, 'Surat tugas telah terbit',
                        "Anda tercantum sebagai anggota tim pada surat tugas nomor {$nomor}. Silakan unduh.",
                        route('dosen.permohonan.show', $p));
                }
                LogAktivitas::catat('terbitkan_surat', "Menerbitkan surat {$nomor} untuk {$p->kode_permohonan}.");
            });

            return $surat;
        });

        return $surat->fresh();
    }

    /** Render PDF surat tugas. URL null = pratinjau (diberi tanda air). */
    public function buatPdf(Permohonan $p, string $nomor, Carbon $tanggal, ?string $urlVerifikasi)
    {
        $pratinjau = $urlVerifikasi === null;
        $qr = QrCode::format('svg')->size(120)->margin(0)->errorCorrection('M')
            ->generate($urlVerifikasi ?? route('verifikasi.publik', 'PRATINJAU'));

        return Pdf::loadView('pdf.surat-tugas', [
            'p' => $p,
            'nomor' => $nomor,
            'tanggal' => $tanggal,
            'qr' => 'data:image/svg+xml;base64,'.base64_encode((string) $qr),
            'logo' => logo_data_uri(),
            'atur' => Pengaturan::semua(),
            'pratinjau' => $pratinjau,
            'urlVerifikasi' => $urlVerifikasi,
        ])->setPaper('a4', 'portrait');
    }

    /** Buat ulang berkas PDF jika hilang dari penyimpanan. */
    public function pastikanBerkas(SuratTugas $s): string
    {
        if (! Storage::disk('local')->exists($s->file_surat)) {
            $pdf = $this->buatPdf($s->permohonan->load(['dosen', 'anggota']), $s->nomor_surat, $s->tanggal_terbit, $s->urlVerifikasi());
            Storage::disk('local')->put($s->file_surat, $pdf->output());
        }

        return Storage::disk('local')->path($s->file_surat);
    }
}
