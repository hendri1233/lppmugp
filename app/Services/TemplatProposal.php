<?php

namespace App\Services;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\SimpleType\Jc;

/**
 * Templat proposal yang dapat diunduh dosen (Penelitian / Pengabdian).
 * Admin dapat menggantinya di menu Pengaturan; bila belum ada, dibuat templat bawaan (.docx).
 */
class TemplatProposal
{
    public const JENIS = ['penelitian' => 'Penelitian', 'pengabdian' => 'Pengabdian'];

    public static function kunci(string $jenis): string
    {
        return 'templat_'.$jenis;
    }

    /** Path absolut berkas templat; templat bawaan dibuat otomatis bila belum ada. */
    public function path(string $jenis): string
    {
        $unggahan = Pengaturan::ambil(self::kunci($jenis));
        if ($unggahan && Storage::disk('local')->exists($unggahan)) {
            return Storage::disk('local')->path($unggahan);
        }

        $bawaan = 'templat/bawaan-'.$jenis.'.docx';
        if (! Storage::disk('local')->exists($bawaan)) {
            $this->buatBawaan($jenis, Storage::disk('local')->path($bawaan));
        }

        return Storage::disk('local')->path($bawaan);
    }

    public function namaUnduhan(string $jenis): string
    {
        $ext = pathinfo($this->path($jenis), PATHINFO_EXTENSION);

        return 'Templat Proposal '.($jenis === 'pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian').' - LPPM UGP.'.$ext;
    }

    public function adalahBawaan(string $jenis): bool
    {
        $unggahan = Pengaturan::ambil(self::kunci($jenis));

        return ! ($unggahan && Storage::disk('local')->exists($unggahan));
    }

    /** Buat templat bawaan berstruktur proposal standar. */
    public function buatBawaan(string $jenis, string $tujuan): void
    {
        File::ensureDirectoryExists(dirname($tujuan));
        $pkm = $jenis === 'pengabdian';
        $atur = Pengaturan::semua();

        // Wajib: escape karakter khusus XML (&, <, >) agar dokumen tidak rusak di Word
        Settings::setOutputEscapingEnabled(true);

        $w = new PhpWord;
        $w->setDefaultFontName('Times New Roman');
        $w->setDefaultFontSize(12);
        $w->addTitleStyle(1, ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER, 'spaceAfter' => 240]);
        $w->addTitleStyle(2, ['bold' => true, 'size' => 12], ['spaceBefore' => 200, 'spaceAfter' => 120]);
        $petunjuk = ['italic' => true, 'color' => '6B7280', 'size' => 11];
        $tengah = ['alignment' => Jc::CENTER];
        $rata = ['alignment' => Jc::BOTH, 'lineHeight' => 1.5];
        $margin = ['marginTop' => 1701, 'marginLeft' => 2268, 'marginRight' => 1701, 'marginBottom' => 1701];

        // Halaman sampul
        $s = $w->addSection($margin);
        $s->addTextBreak(2);
        $s->addText($pkm ? 'PROPOSAL PENGABDIAN KEPADA MASYARAKAT' : 'PROPOSAL PENELITIAN', ['bold' => true, 'size' => 14], $tengah);
        $s->addTextBreak(2);
        $s->addText('[JUDUL KEGIATAN DITULIS DENGAN HURUF KAPITAL, MAKSIMAL 20 KATA]', ['bold' => true, 'size' => 13], $tengah);
        $s->addTextBreak(3);
        $s->addText('[Tempat logo Universitas Gajah Putih]', $petunjuk, $tengah);
        $s->addTextBreak(3);
        $s->addText('Oleh:', [], $tengah);
        $s->addText('Ketua: [Nama Lengkap dan Gelar] — NIDN [..........]', [], $tengah);
        $s->addText('Anggota 1: [Nama Lengkap dan Gelar] — NIDN [..........]', [], $tengah);
        $s->addText('Anggota 2: [Nama Lengkap dan Gelar] — NIDN [..........]', [], $tengah);
        $s->addTextBreak(3);
        $s->addText('PROGRAM STUDI [NAMA PROGRAM STUDI]', ['bold' => true], $tengah);
        $s->addText(mb_strtoupper($atur['nama_universitas']), ['bold' => true], $tengah);
        $s->addText('TAKENGON', ['bold' => true], $tengah);
        $s->addText((string) now()->year, ['bold' => true], $tengah);

        // Halaman pengesahan
        $s = $w->addSection($margin);
        $s->addTitle('HALAMAN PENGESAHAN', 1);
        $t = $s->addTable(['cellMargin' => 60]);
        foreach ([
            'Judul Kegiatan', 'Jenis Kegiatan', 'Ketua Pelaksana', '   a. Nama Lengkap', '   b. NIDN', '   c. Jabatan Fungsional',
            '   d. Program Studi', '   e. Nomor HP / Email', 'Anggota (jumlah dan nama)', $pkm ? 'Mitra Sasaran' : 'Lokasi Penelitian',
            'Lokasi Kegiatan', 'Lama Kegiatan', 'Biaya yang Diusulkan', 'Sumber Dana',
        ] as $baris) {
            $t->addRow();
            $t->addCell(3800)->addText($baris);
            $t->addCell(300)->addText(':');
            $t->addCell(4600)->addText($baris === 'Jenis Kegiatan' ? ($pkm ? 'Pengabdian kepada Masyarakat' : 'Penelitian') : '');
        }
        $s->addTextBreak(2);
        $ttd = $s->addTable();
        $ttd->addRow();
        $kiri = $ttd->addCell(4400);
        $kanan = $ttd->addCell(4400);
        $kiri->addText('Mengetahui,');
        $kiri->addText('Ketua Program Studi,');
        $kiri->addTextBreak(3);
        $kiri->addText('[Nama Lengkap dan Gelar]', ['underline' => 'single', 'bold' => true]);
        $kiri->addText('NIDN [..........]');
        $kanan->addText('Takengon, [tanggal bulan tahun]');
        $kanan->addText('Ketua Pelaksana,');
        $kanan->addTextBreak(3);
        $kanan->addText('[Nama Lengkap dan Gelar]', ['underline' => 'single', 'bold' => true]);
        $kanan->addText('NIDN [..........]');
        $s->addTextBreak(2);
        $s->addText('Menyetujui,', [], $tengah);
        $s->addText('Ketua LPPM Universitas Gajah Putih', [], $tengah);
        $s->addTextBreak(3);
        $s->addText('[Nama Lengkap dan Gelar]', ['underline' => 'single', 'bold' => true], $tengah);
        $s->addText('NIDN [..........]', [], $tengah);

        // Isi proposal
        $s = $w->addSection($margin);
        $s->addTitle('RINGKASAN', 1);
        $s->addText('Ringkasan maksimal 300 kata, memuat latar belakang, tujuan, metode, dan luaran yang ditargetkan. Kata kunci: 3–5 kata.', $petunjuk, $rata);

        $bab = $pkm ? [
            'BAB 1. PENDAHULUAN' => [
                '1.1 Analisis Situasi' => 'Uraikan kondisi mitra sasaran (profil, lokasi, potensi) secara jelas dengan data pendukung.',
                '1.2 Permasalahan Mitra' => 'Rumuskan permasalahan prioritas yang dihadapi mitra dan disepakati bersama.',
                '1.3 Tujuan Kegiatan' => 'Tuliskan tujuan yang ingin dicapai melalui kegiatan ini.',
            ],
            'BAB 2. SOLUSI DAN TARGET LUARAN' => [
                '2.1 Solusi yang Ditawarkan' => 'Jelaskan solusi untuk setiap permasalahan mitra.',
                '2.2 Target Luaran' => 'Contoh: peningkatan keterampilan mitra, produk/jasa, artikel di jurnal pengabdian, publikasi media massa, video kegiatan.',
            ],
            'BAB 3. METODE PELAKSANAAN' => [
                '3.1 Tahapan Kegiatan' => 'Uraikan langkah pelaksanaan: sosialisasi, pelatihan, penerapan teknologi, pendampingan, dan evaluasi.',
                '3.2 Partisipasi Mitra' => 'Jelaskan peran dan kontribusi mitra dalam pelaksanaan kegiatan.',
                '3.3 Evaluasi dan Keberlanjutan' => 'Jelaskan cara mengukur keberhasilan dan keberlanjutan program setelah kegiatan selesai.',
            ],
            'BAB 4. KELAYAKAN TIM PELAKSANA' => [
                '' => 'Uraikan kepakaran ketua dan anggota yang relevan dengan kegiatan, serta pembagian tugas tim.',
            ],
        ] : [
            'BAB 1. PENDAHULUAN' => [
                '1.1 Latar Belakang' => 'Jelaskan permasalahan yang diteliti, urgensi, dan kebaruan penelitian.',
                '1.2 Rumusan Masalah' => 'Tuliskan rumusan masalah dalam bentuk pertanyaan penelitian.',
                '1.3 Tujuan Penelitian' => 'Tuliskan tujuan yang ingin dicapai.',
                '1.4 Manfaat Penelitian' => 'Uraikan manfaat teoretis dan praktis.',
                '1.5 Luaran yang Ditargetkan' => 'Contoh: artikel di jurnal nasional terakreditasi/internasional, prosiding, HKI, prototipe, buku ajar.',
            ],
            'BAB 2. TINJAUAN PUSTAKA' => [
                '2.1 Landasan Teori' => 'Uraikan teori yang relevan dengan mengacu pada pustaka terbaru (10 tahun terakhir).',
                '2.2 Penelitian Terdahulu' => 'Ringkas penelitian sebelumnya dan posisikan penelitian ini (state of the art).',
                '2.3 Peta Jalan Penelitian' => 'Gambarkan roadmap penelitian pengusul.',
            ],
            'BAB 3. METODE PENELITIAN' => [
                '3.1 Jenis dan Pendekatan Penelitian' => 'Tuliskan jenis penelitian (kuantitatif/kualitatif/R&D/eksperimen).',
                '3.2 Lokasi dan Waktu Penelitian' => 'Sebutkan lokasi dan rentang waktu pelaksanaan.',
                '3.3 Populasi, Sampel, dan Data' => 'Jelaskan sumber data dan teknik pengambilan sampel.',
                '3.4 Teknik Pengumpulan dan Analisis Data' => 'Uraikan instrumen dan metode analisis, sertakan diagram alir penelitian.',
            ],
        ];

        foreach ($bab as $judulBab => $sub) {
            $s->addTitle($judulBab, 1);
            foreach ($sub as $judulSub => $isi) {
                if ($judulSub !== '') {
                    $s->addTitle($judulSub, 2);
                }
                $s->addText('[' . $isi . ']', $petunjuk, $rata);
            }
        }

        $s->addTitle($pkm ? 'BAB 5. BIAYA DAN JADWAL KEGIATAN' : 'BAB 4. BIAYA DAN JADWAL PENELITIAN', 1);
        $s->addTitle($pkm ? '5.1 Anggaran Biaya' : '4.1 Anggaran Biaya', 2);
        $tb = $s->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 60]);
        $tb->addRow();
        foreach (['No', 'Jenis Pengeluaran', 'Biaya (Rp)'] as $i => $h) {
            $tb->addCell([600, 5600, 2500][$i])->addText($h, ['bold' => true], $tengah);
        }
        foreach (['Bahan habis pakai', 'Perjalanan', 'Honorarium', 'Lain-lain (publikasi, dokumentasi, laporan)', 'Jumlah'] as $i => $b) {
            $tb->addRow();
            $tb->addCell(600)->addText($b === 'Jumlah' ? '' : (string) ($i + 1), [], $tengah);
            $tb->addCell(5600)->addText($b, $b === 'Jumlah' ? ['bold' => true] : []);
            $tb->addCell(2500)->addText('');
        }
        $s->addTitle($pkm ? '5.2 Jadwal Kegiatan' : '4.2 Jadwal Penelitian', 2);
        $tj = $s->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 60]);
        $tj->addRow();
        $tj->addCell(600)->addText('No', ['bold' => true], $tengah);
        $tj->addCell(4100)->addText('Kegiatan', ['bold' => true], $tengah);
        foreach (range(1, 6) as $b) {
            $tj->addCell(670)->addText('Bln '.$b, ['bold' => true, 'size' => 10], $tengah);
        }
        foreach (['Persiapan', 'Pelaksanaan', 'Evaluasi', 'Penyusunan laporan dan luaran'] as $i => $k) {
            $tj->addRow();
            $tj->addCell(600)->addText((string) ($i + 1), [], $tengah);
            $tj->addCell(4100)->addText($k);
            foreach (range(1, 6) as $b) {
                $tj->addCell(670)->addText('');
            }
        }

        $s->addTitle('DAFTAR PUSTAKA', 1);
        $s->addText('[Tulis daftar pustaka dengan gaya APA atau sesuai ketentuan LPPM. Utamakan sumber 10 tahun terakhir.]', $petunjuk, $rata);
        $s->addTitle('LAMPIRAN', 1);
        $s->addText($pkm
            ? '[Lampiran 1: Biodata ketua dan anggota. Lampiran 2: Surat pernyataan kesediaan bekerja sama dari mitra. Lampiran 3: Peta lokasi mitra.]'
            : '[Lampiran 1: Biodata ketua dan anggota. Lampiran 2: Susunan tim dan pembagian tugas. Lampiran 3: Surat pernyataan ketua peneliti.]', $petunjuk, $rata);
        $s->addTextBreak();
        $s->addText('Catatan: setelah selesai diisi, simpan dokumen sebagai PDF (File → Simpan Sebagai → PDF) lalu unggah di Sistem Surat Tugas LPPM UGP.', ['bold' => true, 'size' => 11, 'color' => '123F8A'], $rata);

        IOFactory::createWriter($w, 'Word2007')->save($tujuan);
    }
}
