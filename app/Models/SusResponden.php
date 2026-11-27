<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SusResponden extends Model
{
    protected $table = 'sus_responden';

    protected $fillable = ['id_user', 'nama_responden', 'peran', 'jawaban', 'skor', 'saran'];

    protected function casts(): array
    {
        return ['jawaban' => 'array', 'skor' => 'float'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public const PERNYATAAN = [
        1 => 'Saya berpikir akan sering menggunakan sistem ini.',
        2 => 'Saya merasa sistem ini terlalu rumit untuk digunakan.',
        3 => 'Saya merasa sistem ini mudah digunakan.',
        4 => 'Saya membutuhkan bantuan orang teknis untuk dapat menggunakan sistem ini.',
        5 => 'Saya merasa fitur-fitur dalam sistem ini terintegrasi dengan baik.',
        6 => 'Saya merasa ada banyak hal yang tidak konsisten dalam sistem ini.',
        7 => 'Saya merasa kebanyakan orang akan cepat memahami cara menggunakan sistem ini.',
        8 => 'Saya merasa sistem ini sangat merepotkan untuk digunakan.',
        9 => 'Saya merasa sangat percaya diri menggunakan sistem ini.',
        10 => 'Saya perlu mempelajari banyak hal sebelum dapat menggunakan sistem ini.',
    ];

    /**
     * Hitung skor SUS: butir ganjil (skor - 1), butir genap (5 - skor), jumlah x 2,5.
     */
    public static function hitungSkor(array $jawaban): float
    {
        $total = 0;
        foreach (range(1, 10) as $i) {
            $nilai = (int) ($jawaban[$i] ?? $jawaban[$i - 1] ?? 3);
            $total += $i % 2 === 1 ? $nilai - 1 : 5 - $nilai;
        }

        return $total * 2.5;
    }

    /** Kategori skor (Grade, Adjective, Acceptability) mengacu Bangor dkk. */
    public static function kategori(float $skor): array
    {
        $grade = match (true) {
            $skor >= 80.3 => 'A',
            $skor >= 74 => 'B',
            $skor >= 68 => 'C',
            $skor >= 51 => 'D',
            default => 'F',
        };

        $adjective = match (true) {
            $skor > 84.1 => 'Best Imaginable (Terbaik)',
            $skor > 80.3 => 'Excellent (Sangat Baik)',
            $skor > 68 => 'Good (Baik)',
            $skor > 51 => 'OK (Cukup)',
            $skor > 25 => 'Poor (Buruk)',
            default => 'Worst Imaginable (Terburuk)',
        };

        $acceptability = match (true) {
            $skor >= 71 => 'Acceptable (Dapat Diterima)',
            $skor >= 51 => 'Marginal (Batas)',
            default => 'Not Acceptable (Tidak Dapat Diterima)',
        };

        return compact('grade', 'adjective', 'acceptability');
    }
}
