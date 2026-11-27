<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatBerkas extends Model
{
    protected $table = 'riwayat_berkas';

    public const UPDATED_AT = null;

    protected $fillable = ['id_permohonan', 'id_user', 'file_path', 'nama_file_asli', 'ukuran', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
