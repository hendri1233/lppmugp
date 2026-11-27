<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    public const UPDATED_AT = null;

    protected $fillable = ['id_user', 'judul', 'pesan', 'tautan', 'dibaca_at', 'created_at'];

    protected function casts(): array
    {
        return ['dibaca_at' => 'datetime', 'created_at' => 'datetime'];
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function scopeBelumDibaca(Builder $q): Builder
    {
        return $q->whereNull('dibaca_at');
    }
}
