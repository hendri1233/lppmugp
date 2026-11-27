# Hasil Pengujian Black Box

Tanggal uji: 20 November 2026 · Lingkungan: PHP 8.5 CLI, MariaDB 10.4 (XAMPP), Chromium headless.
Skenario diuji otomatis dengan PHPUnit (`php artisan test`, 36 tes lulus) dan sebagian juga lewat peramban sungguhan.

| No | Skenario | Hasil yang diharapkan | Bukti (tes otomatis / cara uji) | Hasil |
|---|---|---|---|---|
| 1 | Login dengan akun benar (tiap peran) | Masuk ke dasbor sesuai peran | `AutentikasiTest::test_login_tiap_peran_diarahkan_ke_dasbornya` | Valid |
| 2 | Login dengan kata sandi salah | Pesan "Username atau kata sandi salah." | `AutentikasiTest::test_login_kata_sandi_salah_menampilkan_pesan` | Valid |
| 3 | Dosen kirim form lengkap + PDF valid | Status `diajukan`, notifikasi ke Admin | `AlurPermohonanTest::test_dosen_kirim_form_lengkap_...` + peramban (unggah dengan bilah kemajuan) | Valid |
| 4 | Berkas bukan PDF / > 5 MB | Ditolak dengan pesan jelas | `AlurPermohonanTest::test_berkas_bukan_pdf_atau_lebih_5mb_ditolak` (juga dicegah di sisi peramban) | Valid |
| 5 | Tanggal selesai sebelum tanggal mulai | Galat validasi | `AlurPermohonanTest::test_tanggal_selesai_sebelum_mulai_ditolak` | Valid |
| 6 | Admin minta revisi tanpa catatan | Ditolak, catatan wajib | `AlurPermohonanTest::test_admin_minta_revisi_wajib_catatan_...` | Valid |
| 7 | Admin minta revisi dengan catatan | Status `revisi`, dosen dinotifikasi | idem | Valid |
| 8 | Dosen kirim ulang setelah revisi | Status `diajukan` kembali | `AlurPermohonanTest::test_dosen_kirim_ulang_setelah_revisi_dengan_berkas_baru` | Valid |
| 9 | Admin verifikasi dan teruskan | Status `diverifikasi`, Pimpinan dinotifikasi | `AlurPermohonanTest::test_admin_verifikasi_dan_teruskan_...` + peramban | Valid |
| 10 | Pimpinan setujui | Status `disetujui` | `AlurPermohonanTest::test_pimpinan_setujui` + peramban | Valid |
| 11 | Pimpinan tolak tanpa alasan | Ditolak, alasan wajib | `AlurPermohonanTest::test_pimpinan_tolak_wajib_alasan` | Valid |
| 12 | Admin terbitkan surat | Nomor unik, PDF + QR dibuat | `SuratTugasTest::test_admin_terbitkan_surat_nomor_otomatis_pdf_dan_qr` + peramban | Valid |
| 13 | Terbitkan surat dua kali | Tidak membuat ganda | `SuratTugasTest::test_terbitkan_dua_kali_tidak_membuat_ganda` | Valid |
| 14 | Dosen unduh surat milik sendiri | Berhasil | `SuratTugasTest::test_dosen_unduh_surat_dan_verifikasi_publik_sah` | Valid |
| 15 | Dosen akses permohonan dosen lain lewat URL | 403 | `OtorisasiTest::test_dosen_tidak_bisa_melihat_permohonan_dosen_lain` | Valid |
| 16 | Dosen akses rute Admin | 403 | `OtorisasiTest::test_dosen_tidak_bisa_mengakses_rute_admin_dan_pimpinan` | Valid |
| 17 | Buka `/verifikasi/{kode}` | Tampil "SAH" | `SuratTugasTest::test_dosen_unduh_surat_dan_verifikasi_publik_sah` | Valid |
| 18 | Ekspor laporan PDF dan Excel dengan filter | Berkas sesuai filter | `LaporanDanAdminTest::test_ekspor_laporan_pdf_excel_dan_cetak_sesuai_filter` | Valid |
| 19 | Tampilan di HP 360 px | Tanpa gulir horizontal, semua aksi terjangkau | Peramban 360×780: `scrollWidth = 360` pada Dasbor & Riwayat; nav bawah Dosen tampil | Valid |
| 20 | Lupa kata sandi | Email tautan reset, kata sandi berubah | `AutentikasiTest::test_lupa_kata_sandi_mengirim_tautan_dan_mengubah_sandi` | Valid |

## Tes tambahan
- Penomoran berurutan dan reset tiap tahun (`001/…/XI/2026`, `002/…`, `003/…/XII/2026`, `001/…/I/2027`).
- Nomor manual yang sudah dipakai ditolak; nomor otomatis melanjutkan setelahnya.
- Transisi status tidak sah ditolak (Pimpinan menyetujui permohonan yang belum diverifikasi, Admin merevisi permohonan yang sudah disetujui).
- Admin tidak dapat memutuskan; Pimpinan tidak dapat memverifikasi.
- Login dikunci setelah 5 kali gagal; akun nonaktif tidak bisa masuk dan sesi aktifnya diputus.
- Admin tidak dapat menonaktifkan/menghapus dirinya sendiri atau admin terakhir.
- Draf tanpa berkas, pembatalan (soft delete), ajukan ulang dari permohonan ditolak, persetujuan massal.
- Perhitungan skor SUS (100, 50, 75).
