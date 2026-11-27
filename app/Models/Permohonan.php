<?php

namespace App\Models;

use App\Enums\StatusPermohonan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permohonan extends Model
{
    use SoftDeletes;

    protected $table = 'permohonan';

    protected $fillable = [
        'kode_permohonan', 'id_user', 'jenis_kegiatan', 'judul_kegiatan', 'lokasi',
        'tgl_mulai', 'tgl_selesai', 'tujuan', 'file_proposal', 'nama_file_asli', 'status',
        'catatan_revisi', 'alasan_penolakan', 'id_verifikator', 'id_penyetuju',
        'diajukan_at', 'diverifikasi_at', 'diputuskan_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPermohonan::class,
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
            'diajukan_at' => 'datetime',
            'diverifikasi_at' => 'datetime',
            'diputuskan_at' => 'datetime',
        ];
    }

    public const JENIS = ['Penelitian', 'Pengabdian'];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_verifikator');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_penyetuju');
    }

    /** Anggota tim (selain dosen pengusul/ketua). */
    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaPermohonan::class, 'id_permohonan')->orderBy('urutan')->orderBy('id');
    }

    /** Apakah pengguna tercantum sebagai anggota tim (dosen terdaftar). */
    public function adalahAnggota(User $user): bool
    {
        return $this->relationLoaded('anggota')
            ? $this->anggota->contains('id_user', $user->id)
            : $this->anggota()->where('id_user', $user->id)->exists();
    }

    /** Batasi ke permohonan milik dosen atau yang mencantumkannya sebagai anggota. */
    public function scopeMilikAtauAnggota(Builder $q, User $user): Builder
    {
        return $q->where(fn ($w) => $w->where('id_user', $user->id)
            ->orWhereHas('anggota', fn ($a) => $a->where('id_user', $user->id)));
    }

    public function suratTugas(): HasOne
    {
        return $this->hasOne(SuratTugas::class, 'id_permohonan');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'id_permohonan')->orderBy('created_at')->orderBy('id');
    }

    public function riwayatBerkas(): HasMany
    {
        return $this->hasMany(RiwayatBerkas::class, 'id_permohonan')->orderByDesc('created_at')->orderByDesc('id');
    }

    public function scopeStatus(Builder $q, StatusPermohonan|string $status): Builder
    {
        return $q->where('status', $status instanceof StatusPermohonan ? $status->value : $status);
    }

    /** Pencarian bebas pada kode, judul, lokasi, dan nama/NIDN dosen. */
    public function scopeCari(Builder $q, ?string $kata): Builder
    {
        if (! filled($kata)) {
            return $q;
        }

        return $q->where(function (Builder $w) use ($kata) {
            $w->where('kode_permohonan', 'like', "%{$kata}%")
                ->orWhere('judul_kegiatan', 'like', "%{$kata}%")
                ->orWhere('lokasi', 'like', "%{$kata}%")
                ->orWhereHas('dosen', fn ($d) => $d->where('nama_lengkap', 'like', "%{$kata}%")->orWhere('nidn', 'like', "%{$kata}%"));
        });
    }

    public function jenisLabel(): string
    {
        return $this->jenis_kegiatan === 'Pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian';
    }

    public function bisaDiubahDosen(): bool
    {
        return in_array($this->status, [StatusPermohonan::Draft, StatusPermohonan::Revisi], true);
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, [StatusPermohonan::Draft, StatusPermohonan::Diajukan], true);
    }

    public function sudahTerbit(): bool
    {
        return $this->relationLoaded('suratTugas') ? $this->suratTugas !== null : $this->suratTugas()->exists();
    }

    /** Catatan Admin saat meneruskan ke Pimpinan (riwayat diverifikasi terakhir). */
    public function catatanVerifikasi(): ?string
    {
        return $this->riwayatStatus->where('status_baru', 'diverifikasi')->last()?->catatan;
    }
}
