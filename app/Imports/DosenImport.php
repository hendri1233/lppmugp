<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Impor akun dosen dari Excel/CSV.
 * Kolom: nama_lengkap, nidn, email, no_hp, program_studi, jabatan_fungsional, kata_sandi (opsional).
 * Username = NIDN. Kata sandi kosong => "Dosen#2026".
 */
class DosenImport implements ToCollection, WithHeadingRow
{
    public int $berhasil = 0;

    /** @var string[] */
    public array $galat = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $i => $row) {
            $baris = $i + 2; // baris 1 = judul kolom
            $data = [
                'nama_lengkap' => trim((string) ($row['nama_lengkap'] ?? '')),
                'nidn' => preg_replace('/\D/', '', (string) ($row['nidn'] ?? '')),
                'email' => trim((string) ($row['email'] ?? '')),
                'no_hp' => trim((string) ($row['no_hp'] ?? '')) ?: null,
                'program_studi' => trim((string) ($row['program_studi'] ?? '')) ?: null,
                'jabatan_fungsional' => trim((string) ($row['jabatan_fungsional'] ?? '')) ?: null,
                'kata_sandi' => trim((string) ($row['kata_sandi'] ?? '')) ?: 'Dosen#2026',
            ];

            if ($data['nama_lengkap'] === '' && $data['nidn'] === '' && $data['email'] === '') {
                continue; // baris kosong
            }

            $v = Validator::make($data, [
                'nama_lengkap' => ['required', 'max:100'],
                'nidn' => ['required', 'digits_between:8,20', 'unique:users,nidn', 'unique:users,username'],
                'email' => ['required', 'email', 'max:120', 'unique:users,email'],
                'kata_sandi' => ['min:8'],
            ], [], ['nama_lengkap' => 'nama lengkap', 'kata_sandi' => 'kata sandi']);

            if ($v->fails()) {
                $this->galat[] = "Baris {$baris}: ".implode(' ', $v->errors()->all());

                continue;
            }

            User::query()->create([
                'nama_lengkap' => $data['nama_lengkap'],
                'nidn' => $data['nidn'],
                'username' => $data['nidn'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'],
                'program_studi' => $data['program_studi'],
                'jabatan_fungsional' => $data['jabatan_fungsional'],
                'password' => $data['kata_sandi'],
                'role' => 'dosen',
                'aktif' => true,
            ]);
            $this->berhasil++;
        }
    }
}
