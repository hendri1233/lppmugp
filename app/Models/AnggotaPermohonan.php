<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaPermohonan extends Model
{
    protected $table = 'anggota_permohonan';

    protected $fillable = ['id_permohonan', 'id_user', 'nama', 'nidn', 'program_studi', 'urutan'];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function terdaftar(): bool
    {
        return $this->id_user !== null;
    }
}
