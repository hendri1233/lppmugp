# LPPM UGP — Sistem Permohonan Surat Tugas Penelitian dan PkM

Aplikasi web untuk LPPM Universitas Gajah Putih Takengon. Dosen mengajukan surat tugas secara daring, Admin LPPM memverifikasi, Ketua LPPM menyetujui secara elektronik, lalu sistem menerbitkan **Surat Tugas PDF bernomor otomatis dengan QR verifikasi**.

- Framework: Laravel 12 (PHP 8.2+), MySQL/MariaDB, Blade + Tailwind CSS 4 + Alpine.js + Chart.js
- PDF: barryvdh/laravel-dompdf · Excel: maatwebsite/excel · QR: simplesoftwareio/simple-qrcode

---

## 1. Kebutuhan

| Perangkat | Versi |
|---|---|
| PHP | 8.2 atau lebih baru, ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`, `xml` |
| MySQL / MariaDB | MySQL 8 / MariaDB 10.4+ (XAMPP) |
| Composer | 2.x |
| Node.js | 18+ (hanya untuk membangun aset CSS/JS) |

> **XAMPP:** buka `C:\xampp\php\php.ini`, pastikan baris `extension=gd` dan `extension=zip` **tidak** diawali titik koma (`;`), lalu restart Apache. Keduanya dibutuhkan untuk ekspor Excel dan logo PNG di PDF.

## 2. Instalasi Lokal (XAMPP)

```bash
cd C:\xampp\htdocs\lppm_ugp
composer install
copy .env.example .env          # Linux/Mac: cp .env.example .env
php artisan key:generate
```

Buat database `db_lppm_ugp` (utf8mb4) di phpMyAdmin, lalu sesuaikan `.env`:

```env
DB_DATABASE=db_lppm_ugp
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi + data contoh dan bangun aset:

```bash
php artisan migrate --seed
npm install
npm run build
```

Jalankan server pengembangan:

```bash
serve.bat                 # Windows, batas unggah 10 MB → http://127.0.0.1:8000
# atau
php artisan serve         # perhatikan: php.ini CLI sering membatasi unggah 2 MB
```

> Untuk mengakses lewat Apache XAMPP, arahkan *DocumentRoot*/VirtualHost ke folder `public`, misalnya `http://lppm-ugp.test` → `C:/xampp/htdocs/lppm_ugp/public`, lalu ubah `APP_URL` di `.env`.

### Mengulang data dari awal
```bash
php artisan migrate:fresh --seed
```

## 3. Akun Contoh

| Peran | Username | Kata sandi |
|---|---|---|
| Admin LPPM | `syfa` | `admin` |
| Pimpinan (sementara) | `pimpinan` | `Pimpinan#2026` |
| Dosen (11 orang) | NIDN masing-masing | `Dosen#2026` |

Dosen: Rayuwati (0127028402), Husna Gemasih (1315029001), Drs. Amna (109047001), Muhammad Ihsan (1322028601), Lenawati Asry (1311097701), Shira Thani (1308029001), Yeni Tirtasari (1307099002), Richasanty Septima (1330098501), Ira Zulfa (1324069001), Amru Bin As (1314087701), Hendri Syahputra (1316128202).

Email dosen masih sementara (`{NIDN}@dosen.ugp.ac.id`) — perbarui lewat menu Profil atau Data Pengguna agar notifikasi dan lupa kata sandi berfungsi. Belum ada data permohonan.

> ⚠️ **PENTING: ganti semua kata sandi bawaan sebelum dipakai di produksi.**

## 4. Logo UGP

Letakkan berkas logo resmi di `public/img/logo-ugp.png` (persegi, latar transparan disarankan). Logo juga bisa diunggah dari menu **Pengaturan**. Tanpa logo, sistem memakai logo sementara bertuliskan "UGP".

## 5. Email Notifikasi

- Pengembangan: `MAIL_MAILER=log` → email ditulis ke `storage/logs/laravel.log`.
- Produksi: isi `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`.
- Matikan email sepenuhnya: `LPPM_EMAIL_AKTIF=false` di `.env`, atau hilangkan centang di menu **Pengaturan**. Notifikasi lonceng di aplikasi tetap berjalan.
- Antrean: bawaan `QUEUE_CONNECTION=sync` (email langsung terkirim). Untuk antrean, ubah ke `database` dan jalankan `php artisan queue:work` (di shared hosting lewat cron: `* * * * * php /path/artisan queue:work --stop-when-empty`).

## 6. Deploy ke Shared Hosting

1. Di komputer lokal jalankan `composer install --no-dev --optimize-autoloader` dan `npm run build`.
2. Unggah seluruh folder proyek **di luar** `public_html` (misal `~/lppm_ugp`), lalu salin isi folder `public/` ke `public_html/`.
3. Ubah `public_html/index.php`: ganti `__DIR__.'/../` menjadi `__DIR__.'/../lppm_ugp/` (dua baris: `vendor/autoload.php` dan `bootstrap/app.php`).
4. Buat database di cPanel, impor struktur dengan `php artisan migrate --force` (via SSH) atau ekspor/impor SQL dari lokal.
5. Atur `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `SESSION_SECURE_COOKIE=true`, data DB dan SMTP.
6. Jalankan `php artisan config:cache route:cache view:cache`.
7. Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis (chmod 775).

## 7. Backup Database

```bash
# Windows (XAMPP)
C:\xampp\mysql\bin\mysqldump -u root db_lppm_ugp > backup_lppm_%date:~-4%%date:~3,2%%date:~0,2%.sql
# Linux/cron harian pukul 01.00
0 1 * * * mysqldump -u USER -pPASS db_lppm_ugp | gzip > ~/backup/lppm_$(date +\%F).sql.gz
```
Cadangkan juga folder `storage/app/private` (berkas proposal dan surat tugas).

## 8. Pengujian Otomatis

Tes memakai database terpisah `db_lppm_ugp_test` (lihat `phpunit.xml`), jadi data utama tidak terganggu.

```bash
# buat sekali: CREATE DATABASE db_lppm_ugp_test CHARACTER SET utf8mb4;
php artisan test
```

Hasil terakhir: **36 tes lulus (159 asersi)**. Pemetaan ke skenario Black Box ada di `PENGUJIAN_BLACKBOX.md`.

## 9. Dokumen Lain

| Berkas | Isi |
|---|---|
| `CATATAN_ASUMSI.md` | Keputusan dan asumsi yang diambil selama pembangunan |
| `PANDUAN_PENGGUNA.md` | Panduan singkat per peran (Dosen, Admin, Pimpinan) |
| `PANDUAN_UJI_SUS.md` | Panduan uji usability System Usability Scale |
| `PENGUJIAN_BLACKBOX.md` | Tabel hasil uji Black Box |

## 10. Struktur Penting

```
app/Enums/StatusPermohonan.php     # status + aturan transisi (state machine)
app/Services/PermohonanService.php # buat, unggah berkas, ubah status, notifikasi
app/Services/SuratService.php      # penomoran atomik + PDF + QR
app/Services/Penghitung.php        # penghitung berkunci (SELECT ... FOR UPDATE)
app/Policies/PermohonanPolicy.php  # otorisasi per permohonan
app/Http/Middleware/CekPeran.php   # pembatasan rute per peran
resources/views/components/        # komponen Blade (x-tombol, x-badge-status, ...)
resources/views/pdf/surat-tugas.blade.php  # templat surat tugas
```
