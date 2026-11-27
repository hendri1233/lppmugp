<?php

namespace App\Services;

use App\Enums\StatusPermohonan as S;
use App\Models\Permohonan;
use App\Models\RiwayatBerkas;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Logika bisnis permohonan: pembuatan, unggah berkas, dan transisi status.
 */
class PermohonanService
{
    /** Buat kode unik PMH-{tahun}-{urut 4 digit} secara atomik. */
    public function buatKode(?int $tahun = null): string
    {
        $tahun ??= (int) now()->format('Y');

        return DB::transaction(function () use ($tahun) {
            $kunci = 'permohonan-'.$tahun;
            $n = Penghitung::kunci($kunci);
            do {
                $n++;
                $kode = sprintf('PMH-%d-%04d', $tahun, $n);
            } while (Permohonan::withTrashed()->where('kode_permohonan', $kode)->exists());
            Penghitung::setel($kunci, $n);

            return $kode;
        });
    }

    /** Simpan PDF ke penyimpanan privat dengan nama acak, catat versinya. */
    public function simpanBerkas(Permohonan $p, UploadedFile $file, User $pelaku): void
    {
        $path = $file->storeAs(
            'proposal/'.now()->format('Y/m'),
            Str::random(40).'.pdf',
            'local'
        );

        $p->forceFill([
            'file_proposal' => $path,
            'nama_file_asli' => mb_substr($file->getClientOriginalName(), 0, 255),
        ])->save();

        RiwayatBerkas::query()->create([
            'id_permohonan' => $p->id,
            'id_user' => $pelaku->id,
            'file_path' => $path,
            'nama_file_asli' => $p->nama_file_asli,
            'ukuran' => (int) $file->getSize(),
        ]);
    }

    /**
     * Ganti seluruh anggota tim permohonan.
     *
     * @param  array<int, array{id_user: ?int, nama: string, nidn: ?string, program_studi: ?string}>  $anggota
     */
    public function simpanAnggota(Permohonan $p, array $anggota): void
    {
        $p->anggota()->delete();
        foreach (array_values($anggota) as $i => $a) {
            $p->anggota()->create([...$a, 'urutan' => $i + 1]);
        }
        $p->unsetRelation('anggota');
    }

    /** Buat permohonan baru (sebagai draf atau langsung diajukan). */
    public function buat(User $dosen, array $data, ?UploadedFile $file, bool $kirim, array $anggota = []): Permohonan
    {
        return DB::transaction(function () use ($dosen, $data, $file, $kirim, $anggota) {
            $p = Permohonan::query()->create([
                ...$data,
                'kode_permohonan' => $this->buatKode(),
                'id_user' => $dosen->id,
                'status' => S::Draft,
            ]);

            $this->simpanAnggota($p, $anggota);

            if ($file) {
                $this->simpanBerkas($p, $file, $dosen);
            }

            $this->catatRiwayat($p, $dosen, null, S::Draft->value, $kirim ? null : 'Disimpan sebagai draf.');

            if ($kirim) {
                $this->ubahStatus($p, S::Diajukan, $dosen);
            }

            return $p->refresh();
        });
    }

    /**
     * Ubah status sesuai state machine, catat riwayat, dan kirim notifikasi.
     *
     * @throws TransisiTidakSah
     */
    public function ubahStatus(Permohonan $p, S $baru, User $pelaku, ?string $catatan = null): Permohonan
    {
        return DB::transaction(function () use ($p, $baru, $pelaku, $catatan) {
            // Kunci baris agar dua pengguna tidak mengubah status bersamaan
            $p = Permohonan::query()->lockForUpdate()->findOrFail($p->id);
            $lama = $p->status;

            if (! $lama->bisaKe($baru)) {
                throw new TransisiTidakSah(sprintf(
                    'Status permohonan tidak dapat diubah dari "%s" menjadi "%s".',
                    $lama->label(), $baru->label()
                ));
            }

            $this->pastikanPeranBoleh($pelaku, $p, $baru);

            $atribut = ['status' => $baru];
            switch ($baru) {
                case S::Diajukan:
                    $atribut['diajukan_at'] = now();
                    break;
                case S::Revisi:
                    $atribut['catatan_revisi'] = $catatan;
                    $atribut['id_verifikator'] = $pelaku->id;
                    break;
                case S::Diverifikasi:
                    $atribut['id_verifikator'] = $pelaku->id;
                    $atribut['diverifikasi_at'] = now();
                    break;
                case S::Disetujui:
                    $atribut['id_penyetuju'] = $pelaku->id;
                    $atribut['diputuskan_at'] = now();
                    break;
                case S::Ditolak:
                    $atribut['id_penyetuju'] = $pelaku->id;
                    $atribut['diputuskan_at'] = now();
                    $atribut['alasan_penolakan'] = $catatan;
                    break;
                default:
                    break;
            }
            $p->forceFill($atribut)->save();

            $this->catatRiwayat($p, $pelaku, $lama->value, $baru->value, $catatan);

            DB::afterCommit(fn () => $this->beritahu($p->fresh('dosen'), $lama, $baru));

            return $p;
        });
    }

    /** Hanya Admin yang memverifikasi; hanya Pimpinan yang memutuskan; hanya pemilik yang mengajukan. */
    private function pastikanPeranBoleh(User $pelaku, Permohonan $p, S $baru): void
    {
        $boleh = match ($baru) {
            S::Diajukan => $pelaku->isDosen() && $p->id_user === $pelaku->id,
            S::Revisi, S::Diverifikasi => $pelaku->isAdmin(),
            S::Disetujui, S::Ditolak => $pelaku->isPimpinan(),
            default => false,
        };

        if (! $boleh) {
            throw new TransisiTidakSah('Anda tidak berwenang melakukan perubahan status ini.');
        }
    }

    public function catatRiwayat(Permohonan $p, ?User $pelaku, ?string $lama, string $baru, ?string $catatan = null): void
    {
        RiwayatStatus::query()->create([
            'id_permohonan' => $p->id,
            'id_user' => $pelaku?->id,
            'status_lama' => $lama,
            'status_baru' => $baru,
            'catatan' => $catatan,
            'created_at' => now(),
        ]);
    }

    /** Batalkan permohonan (soft delete) selama masih draf/diajukan. */
    public function batalkan(Permohonan $p, User $dosen): void
    {
        DB::transaction(function () use ($p, $dosen) {
            $p = Permohonan::query()->lockForUpdate()->findOrFail($p->id);
            if (! $p->bisaDibatalkan()) {
                throw new TransisiTidakSah('Permohonan yang sudah diproses tidak dapat dibatalkan.');
            }
            $this->catatRiwayat($p, $dosen, $p->status->value, 'dibatalkan', 'Dibatalkan oleh dosen.');
            $p->delete();
        });
    }

    private function beritahu(Permohonan $p, S $lama, S $baru): void
    {
        $judul = mb_strimwidth($p->judul_kegiatan, 0, 80, '…');
        $nama = $p->dosen->nama_lengkap;

        match ($baru) {
            S::Diajukan => Notifier::keRole(
                User::ROLE_ADMIN,
                $lama === S::Revisi ? 'Perbaikan permohonan dikirim ulang' : 'Permohonan baru',
                $lama === S::Revisi
                    ? "{$nama} telah mengirim perbaikan permohonan {$p->kode_permohonan}: \"{$judul}\"."
                    : "Ada permohonan baru dari {$nama}: \"{$judul}\".",
                route('admin.verifikasi.show', $p)
            ),
            S::Revisi => Notifier::kirim(
                $p->dosen,
                'Permohonan perlu revisi',
                "Permohonan Anda {$p->kode_permohonan} perlu revisi. Lihat catatan dari Admin LPPM.",
                route('dosen.permohonan.show', $p)
            ),
            S::Diverifikasi => Notifier::keRole(
                User::ROLE_PIMPINAN,
                'Menunggu persetujuan',
                "Ada permohonan menunggu persetujuan dari {$nama}: \"{$judul}\".",
                route('pimpinan.persetujuan.show', $p)
            ),
            S::Disetujui => (function () use ($p, $nama) {
                Notifier::kirim($p->dosen, 'Permohonan disetujui',
                    "Permohonan {$p->kode_permohonan} disetujui. Surat tugas sedang diterbitkan oleh Admin LPPM.",
                    route('dosen.permohonan.show', $p));
                Notifier::keRole(User::ROLE_ADMIN, 'Siap diterbitkan',
                    "Permohonan {$p->kode_permohonan} dari {$nama} disetujui Pimpinan. Silakan terbitkan surat tugas.",
                    route('admin.surat.terbitkan', $p));
            })(),
            S::Ditolak => Notifier::kirim(
                $p->dosen,
                'Permohonan ditolak',
                "Permohonan {$p->kode_permohonan} ditolak. Lihat alasan penolakan pada detail permohonan.",
                route('dosen.permohonan.show', $p)
            ),
            default => null,
        };
    }
}
