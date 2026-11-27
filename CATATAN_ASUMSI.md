# Catatan Asumsi dan Keputusan

Hal-hal yang tidak tercantum tegas di PRD diputuskan dengan opsi paling sederhana dan aman berikut.

## Teknis
1. **Laravel 12** (bukan 13). Laravel 13 membutuhkan PHP 8.3, sedangkan PHP XAMPP yang terpasang 8.2.4. `composer.json` dikunci ke platform PHP 8.2.4 agar dependensi tetap kompatibel.
2. **Excel**: `maatwebsite/excel` versi 3.1 (versi 4 butuh PHP 8.3).
3. **QR code** dibuat sebagai SVG (tidak butuh Imagick) dan disematkan di PDF.
4. **Font**: Plus Jakarta Sans dibundel lokal (`@fontsource`) agar tetap tampil tanpa internet. PDF memakai Times (font bawaan dompdf).
5. **Antrean email** bawaan `sync` agar langsung jalan di shared hosting tanpa worker. Notifikasi email mengimplementasikan `ShouldQueue`, jadi cukup ubah `QUEUE_CONNECTION=database` untuk memakai antrean.
6. **Server pengembangan**: `serve.bat` menaikkan batas unggah ke 10 MB karena php.ini CLI di komputer ini hanya 2 MB.
7. **Pengujian** memakai database MySQL terpisah `db_lppm_ugp_test` karena ekstensi `pdo_sqlite` tidak aktif.

## Data & Alur
8. **Draf boleh tanpa berkas**: kolom `file_proposal` dibuat `NULL`-able; berkas tetap **wajib saat dikirim**.
9. **Batalkan permohonan** (F-18) = *soft delete*, dicatat di `riwayat_status` dengan status `dibatalkan` (tidak menambah nilai ENUM status).
10. **Status "Surat Terbit"** bukan status baru; permohonan tetap `disetujui` dan memiliki baris di `surat_tugas`. Riwayat mencatat entri `terbit`.
11. Kolom tambahan `permohonan.diajukan_at` untuk menghitung rata-rata lama proses (diajukan → terbit) dan urutan antrean.
12. **Tabel tambahan**: `program_studi`, `tahun_akademik` (data master), `penghitung` (penomoran atomik), `riwayat_berkas` (versi proposal), `log_aktivitas` (jejak login/aksi), `sus_responden` (kuesioner SUS).
13. **Kode permohonan** `PMH-{tahun}-{4 digit}`, dibuat atomik lewat tabel `penghitung`.
14. **Nomor surat**: jika admin tidak mengubah nomor usulan, nomor dibuat ulang di dalam transaksi berkunci saat terbit (anti ganda walau dua admin menerbitkan bersamaan). Jika diubah manual, sistem menolak nomor yang sudah dipakai dan penghitung melompat ke nomor tersebut.
15. **Catatan verifikasi untuk Pimpinan** (F-32) disimpan sebagai catatan di `riwayat_status` saat Admin meneruskan.
16. **Tahun akademik** pada laporan dipakai sebagai rentang tanggal (mulai–selesai).
17. **Laporan**: status bawaan "Surat Terbit" (rekap F-41, filter tanggal = tanggal terbit). Status lain menampilkan rekap permohonan berdasarkan tanggal dibuat.
18. **Impor dosen**: username = NIDN; kata sandi kosong diisi `Dosen#2026`.
19. **Reset kata sandi oleh Admin** membuat kata sandi acak yang ditampilkan sekali di layar.
20. **Lupa kata sandi** selalu menampilkan pesan yang sama, terdaftar atau tidak, agar daftar email tidak bocor.
21. **Hapus pengguna** hanya untuk akun tanpa data permohonan/surat; selain itu gunakan Nonaktifkan.
22. **Templat proposal**: templat bawaan (.docx, dibuat otomatis dengan PHPWord) memakai struktur proposal umum — sampul, halaman pengesahan, ringkasan, bab pendahuluan/tinjauan pustaka/metode (penelitian) atau analisis situasi/solusi/metode/kelayakan tim (PkM), biaya & jadwal, daftar pustaka, lampiran. **Ganti dengan format resmi LPPM** lewat Pengaturan bila ada. Berkas templat disimpan di `storage/app/private/templat` dan hanya dapat diunduh pengguna yang sudah masuk.
23. **Anggota tim** (tabel `anggota_permohonan`): dosen pengusul otomatis menjadi Ketua. Anggota bisa dosen terdaftar (data nama/NIDN/prodi diambil dari akunnya) atau diketik manual (nama wajib, NIDN & prodi/instansi opsional). Maksimal 10 anggota; pengusul sendiri dan anggota ganda diabaikan. Anggota terdaftar boleh melihat permohonan, mengunduh proposal dan surat, serta menerima notifikasi saat surat terbit, tetapi tidak dapat mengubah/membatalkan. Di surat tugas, bila ada anggota, identitas ditampilkan sebagai tabel tim (No, Nama, NIDN, Program Studi, Jabatan dalam Tim). Anggota disalin saat "Ajukan Ulang".
24. **Tanda tangan**: surat disahkan secara elektronik dengan QR verifikasi dan nama penandatangan; belum ada unggahan gambar tanda tangan basah.

## Pertanyaan Terbuka (PRD Bagian 20) — nilai bawaan yang dipakai
| Pertanyaan | Nilai bawaan | Cara mengubah |
|---|---|---|
| Warna resmi & logo UGP | Token PRD 9.2; logo sementara "UGP" | Taruh `public/img/logo-ugp.png` atau unggah di Pengaturan |
| Format kop & isi surat | Templat PRD 4.6 | Pengaturan (nama lembaga, alamat, paragraf) atau `resources/views/pdf/surat-tugas.blade.php` |
| Versi PHP & batas unggah hosting | PHP 8.2, PDF 5 MB | `config/lppm.php` (`maks_unggah_kb`) |
| Email institusi | Aktif, driver `log` saat pengembangan | `.env` (SMTP) / Pengaturan |
| Nama & jabatan penandatangan | "Ketua LPPM UGP" / "Ketua LPPM Universitas Gajah Putih" | Menu Pengaturan |
| Alamat lembaga | Simpang Kelaping, Kec. Pegasing, Kabupaten Aceh Tengah, Aceh 24552 (dari pengguna) | Menu Pengaturan |

## Pengembangan Lanjutan (di luar lingkup)
Pencairan dana, kontrak penelitian, laporan akhir kegiatan, surat izin ke pihak luar, integrasi SIAKAD/PDDikti, aplikasi mobile native, unggah tanda tangan basah, mode gelap.
