<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Tugas {{ $nomor }}</title>
    <style>
        @page { size: A4 portrait; margin: 1.6cm 2.2cm 2.2cm 2.5cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.45; color: #000; }
        .kop { width: 100%; border-bottom: 3px double #0B2A5B; padding-bottom: 6px; }
        .kop td { vertical-align: middle; }
        .kop .logo { width: 82px; }
        .kop .teks { text-align: center; padding-right: 30px; }
        .kop p { text-align: center; }
        .kop .univ { font-size: 15pt; font-weight: bold; text-transform: uppercase; color: #0B2A5B; letter-spacing: .5px; margin: 0; }
        .kop .lembaga { font-size: 10.5pt; font-weight: bold; margin: 0; }
        .kop .alamat { font-size: 9pt; margin: 2px 0 0; line-height: 1.3; }
        .judul { text-align: center; margin: 22px 0 0; }
        .judul h1 { font-size: 14pt; text-decoration: underline; margin: 0; letter-spacing: 2px; }
        .judul p { margin: 2px 0 0; text-align: center; }
        p { margin: 0 0 8px; text-align: justify; }
        table.identitas { margin: 6px 0 12px 28px; border-collapse: collapse; }
        table.identitas td { padding: 2px 0; vertical-align: top; }
        table.identitas td.lbl { width: 150px; }
        table.identitas td.sep { width: 18px; }
        .ttd { width: 290px; margin-left: auto; margin-top: 20px; }
        .ttd p { text-align: left; margin: 0; }
        .ttd .qr { margin: 6px 0; }
        .ttd .qr img { width: 92px; height: 92px; }
        .catatan { position: fixed; bottom: -1.3cm; left: 0; right: 0; border-top: 1px solid #999; padding-top: 4px; font-size: 8.5pt; color: #333; line-height: 1.3; }
        .tandaair { position: fixed; top: 38%; left: 0; right: 0; text-align: center; font-size: 80pt; font-weight: bold; color: #E5E7EB; transform: rotate(-30deg); z-index: -1; letter-spacing: 8px; }
    </style>
</head>
<body>
    @if ($pratinjau)
        <div class="tandaair">PRATINJAU</div>
    @endif

    <table class="kop">
        <tr>
            <td class="logo">@if ($logo)<img src="{{ $logo }}" style="width:78px;height:78px" alt="Logo">@endif</td>
            <td class="teks">
                <p class="univ">{{ $atur['nama_universitas'] }}</p>
                <p class="lembaga">{{ $atur['nama_lembaga'] }}</p>
                <p class="alamat">{{ $atur['alamat_lembaga'] }}@if ($atur['kontak_lembaga'])<br>{{ $atur['kontak_lembaga'] }}@endif</p>
            </td>
        </tr>
    </table>

    <div class="judul">
        <h1>SURAT TUGAS</h1>
        <p>Nomor: {{ $nomor }}</p>
    </div>

    <div style="margin-top: 18px;">
        <p>{{ $atur['paragraf_pembuka'] }}</p>

        <table class="identitas">
            <tr><td class="lbl">Nama</td><td class="sep">:</td><td><strong>{{ $p->dosen->nama_lengkap }}</strong></td></tr>
            <tr><td class="lbl">NIDN</td><td class="sep">:</td><td>{{ $p->dosen->nidn ?? '-' }}</td></tr>
            <tr><td class="lbl">Jabatan Fungsional</td><td class="sep">:</td><td>{{ $p->dosen->jabatan_fungsional ?: '-' }}</td></tr>
            <tr><td class="lbl">Program Studi</td><td class="sep">:</td><td>{{ $p->dosen->program_studi ?: '-' }}</td></tr>
        </table>

        <p>Untuk melaksanakan kegiatan {{ $p->jenis_kegiatan === 'Pengabdian' ? 'Pengabdian kepada Masyarakat (PkM)' : 'Penelitian' }} dengan rincian sebagai berikut:</p>

        <table class="identitas">
            <tr><td class="lbl">Judul Kegiatan</td><td class="sep">:</td><td><strong>{{ $p->judul_kegiatan }}</strong></td></tr>
            <tr><td class="lbl">Lokasi</td><td class="sep">:</td><td>{{ $p->lokasi }}</td></tr>
            <tr><td class="lbl">Waktu Pelaksanaan</td><td class="sep">:</td><td>{{ rentang_tgl($p->tgl_mulai, $p->tgl_selesai) }}</td></tr>
        </table>

        <p>{{ $atur['paragraf_penutup'] }}</p>
    </div>

    <div class="ttd">
        <p>Dikeluarkan di {{ $atur['kota_terbit'] }}</p>
        <p>Pada tanggal {{ tgl_indo($tanggal) }}</p>
        <p style="margin-top: 6px;">{{ $atur['jabatan_penandatangan'] }},</p>
        <div class="qr"><img src="{{ $qr }}" alt="QR verifikasi"></div>
        <p><strong><u>{{ $atur['nama_penandatangan'] }}</u></strong></p>
        @if ($atur['nidn_penandatangan'])<p>NIDN. {{ $atur['nidn_penandatangan'] }}</p>@endif
    </div>

    <div class="catatan">
        Dokumen ini disahkan secara elektronik oleh {{ $atur['jabatan_penandatangan'] }} melalui Sistem Surat Tugas LPPM UGP dan tidak memerlukan tanda tangan basah.
        Keaslian dokumen dapat diperiksa dengan memindai kode QR atau membuka: {{ $urlVerifikasi ?? '(tersedia setelah surat diterbitkan)' }}
    </div>
</body>
</html>
