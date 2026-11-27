# LPPM UGP — catatan untuk asisten AI

Aplikasi Laravel 12 (PHP ≥ 8.2, dikunci ke platform 8.2.4 untuk XAMPP) untuk permohonan surat tugas LPPM Universitas Gajah Putih. Spesifikasi lengkap: PRD dari pengguna; keputusan di `CATATAN_ASUMSI.md`.

- Semua teks yang tampil ke pengguna **wajib Bahasa Indonesia**.
- Database: MySQL `db_lppm_ugp`; tes memakai `db_lppm_ugp_test`. Setiap perubahan skema → buat migrasi baru lalu jalankan `php artisan migrate`.
- Perubahan status permohonan **selalu** lewat `App\Services\PermohonanService::ubahStatus()` (state machine + riwayat + notifikasi). Penerbitan surat lewat `SuratService::terbitkan()`.
- Tampilan: komponen Blade di `resources/views/components`, token warna di `resources/css/app.css` (`@theme`). Setelah mengubah view/CSS jalankan `npm run build`.
- Tes: `php artisan test`. Server dev: `serve.bat`.
