<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    public const UPDATED_AT = null;

    protected $fillable = ['id_user', 'aksi', 'keterangan', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /** Catat aksi penting (login, logout, penerbitan, pengelolaan pengguna). */
    public static function catat(string $aksi, ?string $keterangan = null, ?int $idUser = null): void
    {
        $req = request();
        self::query()->create([
            'id_user' => $idUser ?? auth()->id(),
            'aksi' => $aksi,
            'keterangan' => $keterangan,
            'ip_address' => $req?->ip(),
            'user_agent' => mb_substr((string) $req?->userAgent(), 0, 255),
        ]);
    }
}
