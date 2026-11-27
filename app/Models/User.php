<?php

namespace App\Models;

use App\Notifications\AturUlangKataSandi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_DOSEN = 'dosen';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PIMPINAN = 'pimpinan';

    public const LABEL_ROLE = [
        'dosen' => 'Dosen',
        'admin' => 'Admin LPPM',
        'pimpinan' => 'Pimpinan',
    ];

    protected $fillable = [
        'nama_lengkap', 'nidn', 'username', 'email', 'no_hp',
        'program_studi', 'jabatan_fungsional', 'password', 'role', 'aktif',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class, 'id_user');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_user');
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPimpinan(): bool
    {
        return $this->role === self::ROLE_PIMPINAN;
    }

    public function labelRole(): string
    {
        return self::LABEL_ROLE[$this->role] ?? $this->role;
    }

    /** Rute dasbor sesuai peran. */
    public function ruteDasbor(): string
    {
        return route($this->role.'.dasbor');
    }

    public function inisial(): string
    {
        $bersih = preg_replace('/,.*$/', '', $this->nama_lengkap); // buang gelar belakang
        $bersih = preg_replace('/\b(Dr|Ir|Prof|Drs|Dra|H|Hj)\.\s*/i', '', $bersih);
        $kata = preg_split('/\s+/', trim($bersih));

        return mb_strtoupper(mb_substr($kata[0] ?? 'U', 0, 1).mb_substr($kata[1] ?? '', 0, 1));
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new AturUlangKataSandi($token));
    }
}
