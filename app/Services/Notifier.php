<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Models\User;
use App\Notifications\PemberitahuanEmail;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Mengirim notifikasi dalam aplikasi (tabel notifikasi) dan email.
 */
class Notifier
{
    public static function kirim(User|Collection|array $penerima, string $judul, string $pesan, ?string $tautan = null): void
    {
        $daftar = $penerima instanceof User ? collect([$penerima]) : collect($penerima);

        foreach ($daftar->unique('id') as $user) {
            Notifikasi::query()->create([
                'id_user' => $user->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'tautan' => $tautan,
            ]);

            if (self::emailAktif() && $user->aktif) {
                try {
                    $user->notify(new PemberitahuanEmail($judul, $pesan, $tautan));
                } catch (\Throwable $e) {
                    // Kegagalan email tidak boleh menggagalkan proses utama
                    Log::warning('Gagal mengirim email notifikasi: '.$e->getMessage());
                }
            }
        }
    }

    public static function keRole(string $role, string $judul, string $pesan, ?string $tautan = null): void
    {
        self::kirim(User::query()->where('role', $role)->where('aktif', true)->get(), $judul, $pesan, $tautan);
    }

    public static function emailAktif(): bool
    {
        return (bool) config('lppm.email_aktif') && Pengaturan::ambil('email_notifikasi_aktif', '1') === '1';
    }
}
