<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Penghitung berurutan yang aman dari balapan (race condition).
 * WAJIB dipanggil di dalam DB::transaction() agar kunci baris (SELECT ... FOR UPDATE) berlaku.
 */
class Penghitung
{
    /** Ambil nilai saat ini dengan mengunci barisnya hingga transaksi selesai. */
    public static function kunci(string $kunci): int
    {
        DB::table('penghitung')->insertOrIgnore(['kunci' => $kunci, 'nilai' => 0]);

        return (int) DB::table('penghitung')->where('kunci', $kunci)->lockForUpdate()->value('nilai');
    }

    public static function setel(string $kunci, int $nilai): void
    {
        DB::table('penghitung')->where('kunci', $kunci)->update(['nilai' => $nilai]);
    }

    /** Intip nilai tanpa mengunci (hanya untuk usulan/pratinjau). */
    public static function intip(string $kunci): int
    {
        return (int) DB::table('penghitung')->where('kunci', $kunci)->value('nilai');
    }
}
