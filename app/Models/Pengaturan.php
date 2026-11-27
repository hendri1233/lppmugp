<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Pengaturan kunci-nilai (kop surat, penandatangan, prefiks nomor, dll).
 */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['kunci', 'nilai'];

    public const BAWAAN = [
        'nama_lembaga' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)',
        'nama_universitas' => 'Universitas Gajah Putih',
        'alamat_lembaga' => 'Simpang Kelaping, Kec. Pegasing, Kabupaten Aceh Tengah, Aceh 24552',
        'kontak_lembaga' => 'Telp. (0643) 21000 · Email: lppm@ugp.ac.id · Laman: lppm.ugp.ac.id',
        'logo_path' => '',
        'nama_penandatangan' => 'Ketua LPPM UGP',
        'jabatan_penandatangan' => 'Ketua LPPM Universitas Gajah Putih',
        'nidn_penandatangan' => '',
        'prefiks_nomor' => 'LPPM-UGP/ST',
        'kota_terbit' => 'Takengon',
        'email_notifikasi_aktif' => '1',
        'templat_penelitian' => '',
        'templat_pengabdian' => '',
        'paragraf_pembuka' => 'Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) Universitas Gajah Putih dengan ini menugaskan:',
        'paragraf_penutup' => 'Demikian surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab. Setelah kegiatan selesai, yang bersangkutan diharapkan menyampaikan laporan kepada LPPM Universitas Gajah Putih.',
    ];

    public static function semua(): array
    {
        return Cache::rememberForever('pengaturan.semua', function () {
            return array_merge(self::BAWAAN, self::query()->pluck('nilai', 'kunci')->map(fn ($v) => (string) $v)->all());
        });
    }

    public static function ambil(string $kunci, ?string $bawaan = null): ?string
    {
        return self::semua()[$kunci] ?? $bawaan;
    }

    public static function simpan(array $data): void
    {
        foreach ($data as $kunci => $nilai) {
            self::query()->updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }
        Cache::forget('pengaturan.semua');
    }
}
