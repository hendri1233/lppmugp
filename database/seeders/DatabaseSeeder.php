<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data awal: pengaturan, data master, akun admin, akun pimpinan sementara, dan daftar dosen.
 * PERINGATAN: ganti kata sandi bawaan setelah login pertama.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::simpan(Pengaturan::BAWAAN);

        foreach ([
            ['Teknik Informatika', 'Fakultas Teknik'],
            ['Teknik Sipil', 'Fakultas Teknik'],
            ['Agroteknologi', 'Fakultas Pertanian'],
            ['Manajemen', 'Fakultas Ekonomi'],
            ['Pendidikan Guru Sekolah Dasar (PGSD)', 'Fakultas Keguruan dan Ilmu Pendidikan'],
        ] as [$nama, $fak]) {
            ProgramStudi::query()->updateOrCreate(['nama' => $nama], ['fakultas' => $fak]);
        }

        TahunAkademik::query()->updateOrCreate(['nama' => '2025/2026'], ['tanggal_mulai' => '2025-09-01', 'tanggal_selesai' => '2026-08-31', 'aktif' => false]);
        TahunAkademik::query()->updateOrCreate(['nama' => '2026/2027'], ['tanggal_mulai' => '2026-09-01', 'tanggal_selesai' => '2027-08-31', 'aktif' => true]);

        // Admin LPPM
        User::query()->updateOrCreate(['username' => 'syfa'], [
            'nama_lengkap' => 'Syfa', 'email' => 'syfa@ugp.ac.id',
            'password' => 'admin', 'role' => 'admin', 'aktif' => true,
        ]);

        // Pimpinan sementara (ubah nama/akun di menu Data Pengguna)
        User::query()->updateOrCreate(['username' => 'pimpinan'], [
            'nama_lengkap' => 'Ketua LPPM UGP', 'email' => 'ketua.lppm@ugp.ac.id',
            'password' => 'Pimpinan#2026', 'role' => 'pimpinan', 'aktif' => true,
        ]);

        // Dosen: username = NIDN, kata sandi awal Dosen#2026
        $dosen = [
            ['Rayuwati, M.Kom', '0127028402'],
            ['Husna Gemasih, S.Inf., M.Cs', '1315029001'],
            ['Drs. Amna, M.IT', '109047001'],
            ['Muhammad Ihsan, S.T., M.Sc', '1322028601'],
            ['Lenawati Asry, S.Ag., M.A', '1311097701'],
            ['Shira Thani, S.H., M.H', '1308029001'],
            ['Yeni Tirtasari, S.Pd., M.Pfi', '1307099002'],
            ['Richasanty Septima, S.Si., M.Mat', '1330098501'],
            ['Ira Zulfa, ST., M.Cs.', '1324069001'],
            ['Amru Bin As, S.Pd., M.Pd', '1314087701'],
            ['Hendri Syahputra, S.T., M.T.', '1316128202'],
            ['Ratnawati, S.E., M.M.', '0121076501'],
            ['Rahma Diana, S.E.I., M.M.', '1301019402'],
            ['Rizki Ananda', '0112119101'],
            ['Irna Hidayah', '1326089202'],
            ['Basyirah, S.E., M.M.', '0117056901'],
            ['Erna, S.E., M.S.M.', '0101118203'],
            ['Ramiati', '130608840'],
            ['Suknah', '0115087104'],
            ['Elisa Khairani, S.E., M.S.M.', '0102047501'],
            ['Viana Safrida', '1323088501'],
            ['Bambang Surahman, S.E., M.Ak.', '0104027403'],
            ['Muhsin Efendi', '1318048502'],
            ['Anna Permatasari Kamarudin', '0104037101'],
            ['Ridha Yuniara', '1311069302'],
            ['Mawarni Fatma, S.H., M.H.', '0113076101'],
            ['Sukanto', '8994460022'],
            ['Sabri, S.E., M.S.M.', '1306057901'],
            ['Erita', '1314027501'],
            ['Whin Themas Mico Saputra', '1330089301'],
            ['Rahmadi Asri, S.Inf., M.Kom', '1328089001'],
            ['Ratna Dewi, S.Kom., M.Kom', '1305109002'],
            ['Zulida Susanti', '1316078501'],
            ['Mahmuda Saputra, S.Kom., M.Kom', '1326098901'],
            ['Dr. Adnan, S.E., M.Si.', '0101016102'],
            ['Abd. Jalil, M., S.E., M.Si.', '0106056602'],
            ['Masri Ramadhan, S.E., M.Si.', '0105058701'],
            ['Syahidin, S.E., M.Si.', '1325029002'],
            ['Syarifudin, S.E., M.M.', '1313046801'],
            ['Zainudin, S.E., M.S.M.', '0112117401'],
            ['Firmansyah, S.E., M.S.M.', '1303128001'],
            ['Drs. Amiruddin, S.E., M.M.', '0002046101'],
        ];

        $nomorHp = [
            '0127028402' => '085270991819',
            '1322028601' => '081375751515',
            '1311097701' => '082369455816',
            '1330098501' => '085277477199',
            '1324069001' => '082165082997',
            '1314087701' => '085362234587',
            '1316128202' => '082168780927',
            '1328089001' => '085296020902',
            '1305109002' => '08527613125',
            '1326098901' => '081229472841',
        ];

        foreach ($dosen as [$nama, $nidn]) {
            User::query()->updateOrCreate(['nidn' => $nidn], [
                'nama_lengkap' => $nama,
                'username' => $nidn,
                // Email sementara (wajib unik); dosen dapat menggantinya di menu Profil
                'email' => $nidn.'@dosen.ugp.ac.id',
                'password' => 'Dosen#2026',
                'role' => 'dosen',
                'aktif' => true,
                'no_hp' => $nomorHp[$nidn] ?? null,
            ]);
        }
    }
}
