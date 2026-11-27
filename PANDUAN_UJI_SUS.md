# Panduan Pengujian Usability — System Usability Scale (SUS)

## 1. Persiapan
- Responden minimal 5 orang per peran (disarankan: 10 Dosen, 2–3 Admin, 1–2 Pimpinan).
- Gunakan akun uji (lihat README) atau akun nyata di server uji.
- Responden **belum pernah** dilatih menggunakan sistem; penguji hanya mengamati dan mencatat.
- Siapkan satu berkas PDF proposal contoh (< 5 MB) untuk dosen.

## 2. Daftar Tugas Uji

| No | Peran | Tugas | Kriteria berhasil |
|---|---|---|---|
| T1 | Dosen | Masuk ke sistem | Sampai di Dasbor Dosen |
| T2 | Dosen | Ajukan surat tugas penelitian dengan proposal PDF | Toast "Permohonan berhasil dikirim." (< 3 menit) |
| T3 | Dosen | Temukan status permohonan yang baru diajukan | Membuka Riwayat → Detail |
| T4 | Dosen | Perbaiki permohonan berstatus "Perlu Revisi" dan kirim ulang | Status kembali "Diajukan" |
| T5 | Dosen | Unduh surat tugas yang sudah terbit | Berkas PDF terunduh |
| T6 | Admin | Periksa permohonan terlama dan minta revisi | Toast "Catatan revisi telah dikirim ke dosen." |
| T7 | Admin | Verifikasi dan teruskan permohonan ke Pimpinan | Status "Diverifikasi" |
| T8 | Admin | Terbitkan surat tugas untuk permohonan yang disetujui | Halaman "Surat tugas berhasil diterbitkan" |
| T9 | Admin | Ekspor rekap surat bulan ini ke Excel | Berkas .xlsx terunduh |
| T10 | Pimpinan | Setujui satu permohonan | Status "Disetujui" |
| T11 | Pimpinan | Tolak satu permohonan dengan alasan | Status "Ditolak" |

Catat untuk tiap tugas: berhasil/tidak, waktu, jumlah kesalahan, komentar.

## 3. Kuesioner
Setelah semua tugas, responden membuka menu akun (kanan atas) → **Isi Kuesioner Kepuasan** (`/kuesioner-sus`). Jawaban tersimpan dan skor dihitung otomatis; rekap tersedia di menu Admin **Hasil Uji SUS**.

Skala: 1 = Sangat Tidak Setuju, 2 = Tidak Setuju, 3 = Netral, 4 = Setuju, 5 = Sangat Setuju.

| No | Pernyataan |
|---|---|
| 1 | Saya berpikir akan sering menggunakan sistem ini. |
| 2 | Saya merasa sistem ini terlalu rumit untuk digunakan. |
| 3 | Saya merasa sistem ini mudah digunakan. |
| 4 | Saya membutuhkan bantuan orang teknis untuk dapat menggunakan sistem ini. |
| 5 | Saya merasa fitur-fitur dalam sistem ini terintegrasi dengan baik. |
| 6 | Saya merasa ada banyak hal yang tidak konsisten dalam sistem ini. |
| 7 | Saya merasa kebanyakan orang akan cepat memahami cara menggunakan sistem ini. |
| 8 | Saya merasa sistem ini sangat merepotkan untuk digunakan. |
| 9 | Saya merasa sangat percaya diri menggunakan sistem ini. |
| 10 | Saya perlu mempelajari banyak hal sebelum dapat menggunakan sistem ini. |

## 4. Rumus Skor
- Butir **ganjil** (1, 3, 5, 7, 9): kontribusi = skor − 1
- Butir **genap** (2, 4, 6, 8, 10): kontribusi = 5 − skor
- **Skor SUS = jumlah kontribusi × 2,5** (rentang 0–100)
- Skor akhir sistem = rata-rata skor seluruh responden.

Contoh: jawaban 4,2,4,2,4,2,4,2,4,2 → (3+3+3+3+3+3+3+3+3+3) × 2,5 = **75**.

## 5. Kategori Skor

| Skor | Grade | Adjective | Acceptability |
|---|---|---|---|
| ≥ 80,3 | A | Excellent / Best Imaginable (> 84,1) | Acceptable |
| 74 – 80,2 | B | Good | Acceptable |
| 68 – 73,9 | C | Good (68–71: OK–Good) | Acceptable (≥ 71) / Marginal High |
| 51 – 67,9 | D | OK | Marginal |
| < 51 | F | Poor / Worst Imaginable (≤ 25) | Not Acceptable |

Target PRD: **≥ 68** (dapat diterima), sasaran **≥ 80**.

## 6. Templat Tabel Hasil

### Dosen
| Responden | P1 | P2 | P3 | P4 | P5 | P6 | P7 | P8 | P9 | P10 | Skor SUS |
|---|---|---|---|---|---|---|---|---|---|---|---|
| D1 | | | | | | | | | | | |
| D2 | | | | | | | | | | | |
| … | | | | | | | | | | | |
| **Rata-rata** | | | | | | | | | | | |

### Admin
| Responden | P1 | P2 | P3 | P4 | P5 | P6 | P7 | P8 | P9 | P10 | Skor SUS |
|---|---|---|---|---|---|---|---|---|---|---|---|
| A1 | | | | | | | | | | | |
| **Rata-rata** | | | | | | | | | | | |

### Pimpinan
| Responden | P1 | P2 | P3 | P4 | P5 | P6 | P7 | P8 | P9 | P10 | Skor SUS |
|---|---|---|---|---|---|---|---|---|---|---|---|
| K1 | | | | | | | | | | | |
| **Rata-rata** | | | | | | | | | | | |

### Ringkasan
| Peran | Jumlah responden | Rata-rata SUS | Grade | Adjective | Acceptability |
|---|---|---|---|---|---|
| Dosen | | | | | |
| Admin | | | | | |
| Pimpinan | | | | | |
| **Keseluruhan** | | | | | |
