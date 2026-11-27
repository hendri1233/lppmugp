<?php

namespace App\Models;

use App\Enums\StatusPermohonan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    public const UPDATED_AT = null;

    protected $fillable = ['id_permohonan', 'id_user', 'status_lama', 'status_baru', 'catatan', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'id_permohonan')->withTrashed();
    }

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function labelLama(): string
    {
        return StatusPermohonan::labelDari($this->status_lama);
    }

    public function labelBaru(): string
    {
        return StatusPermohonan::labelDari($this->status_baru);
    }
}
