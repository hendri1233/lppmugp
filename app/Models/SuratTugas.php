<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratTugas extends Model
{
    protected $table = 'surat_tugas';

    protected $fillable = [
        'id_permohonan', 'nomor_surat', 'nomor_urut', 'tahun', 'tanggal_terbit',
        'kode_verifikasi', 'file_surat', 'diterbitkan_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'nomor_urut' => 'integer',
            'tahun' => 'integer',
        ];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'id_permohonan')->withTrashed();
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh');
    }

    public function urlVerifikasi(): string
    {
        return route('verifikasi.publik', $this->kode_verifikasi);
    }
}
