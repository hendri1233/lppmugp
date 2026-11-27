<?php

namespace Tests;

use App\Enums\StatusPermohonan as S;
use App\Models\Permohonan;
use App\Models\User;
use App\Services\PermohonanService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;

abstract class TestCase extends BaseTestCase
{
    protected function pdf(string $nama = 'proposal.pdf', int $kb = 50): UploadedFile
    {
        return UploadedFile::fake()->create($nama, $kb, 'application/pdf');
    }

    protected function dataKegiatan(array $timpa = []): array
    {
        return array_merge([
            'jenis_kegiatan' => 'Penelitian',
            'judul_kegiatan' => 'Rancang Bangun Sistem Informasi Pertanian Kopi Gayo',
            'lokasi' => 'Kebayakan, Aceh Tengah',
            'tgl_mulai' => '2026-12-01',
            'tgl_selesai' => '2026-12-10',
            'tujuan' => 'Uji coba',
        ], $timpa);
    }

    /** Buat permohonan lalu majukan statusnya hingga $sampai memakai layanan asli. */
    protected function permohonan(User $dosen, S $sampai = S::Diajukan): Permohonan
    {
        $layanan = app(PermohonanService::class);
        $p = $layanan->buat($dosen, $this->dataKegiatan(), $this->pdf(), $sampai !== S::Draft);
        $admin = User::query()->where('role', 'admin')->first() ?? User::factory()->admin()->create();
        $pimpinan = User::query()->where('role', 'pimpinan')->first() ?? User::factory()->pimpinan()->create();

        if ($sampai === S::Revisi) {
            $layanan->ubahStatus($p, S::Revisi, $admin, 'Mohon lengkapi lembar pengesahan.');
        }
        if (in_array($sampai, [S::Diverifikasi, S::Disetujui, S::Ditolak], true)) {
            $layanan->ubahStatus($p, S::Diverifikasi, $admin);
        }
        if ($sampai === S::Disetujui) {
            $layanan->ubahStatus($p, S::Disetujui, $pimpinan);
        }
        if ($sampai === S::Ditolak) {
            $layanan->ubahStatus($p, S::Ditolak, $pimpinan, 'Tidak sesuai roadmap penelitian.');
        }

        return $p->refresh();
    }
}
