<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/** Templat Excel untuk impor akun dosen. */
class TemplatImporDosen implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return ['nama_lengkap', 'nidn', 'email', 'no_hp', 'program_studi', 'jabatan_fungsional', 'kata_sandi'];
    }

    public function array(): array
    {
        return [
            ['Contoh Nama, S.Kom., M.Kom.', '0112018901', 'contoh.dosen@ugp.ac.id', '081234567890', 'Teknik Informatika', 'Asisten Ahli', ''],
        ];
    }
}
