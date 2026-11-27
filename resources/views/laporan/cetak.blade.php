<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan Surat Tugas · LPPM UGP</title>
    <style>
        @page { size: A4 landscape; margin: 14mm; }
        body { font-family: 'Times New Roman', Tinos, serif; color: #111; font-size: 12px; margin: 0; padding: 16px; }
        .kop { display: flex; align-items: center; gap: 14px; border-bottom: 3px double #0B2A5B; padding-bottom: 10px; margin-bottom: 14px; }
        .kop img { width: 64px; height: 64px; }
        .kop h1 { font-size: 16px; margin: 0; text-transform: uppercase; }
        .kop p { margin: 2px 0 0; font-size: 11px; }
        h2 { text-align: center; font-size: 15px; margin: 6px 0 2px; text-transform: uppercase; }
        .sub { text-align: center; margin: 0 0 12px; font-size: 11px; }
        .ringkas { margin: 0 0 10px; font-size: 12px; }
        table.rekap { width: 100%; border-collapse: collapse; }
        table.rekap th, table.rekap td { border: 1px solid #555; padding: 4px 6px; vertical-align: top; text-align: left; }
        table.rekap th { background: #E6EEFB; }
        .ttd { margin-top: 24px; width: 260px; margin-left: auto; text-align: left; }
        .aksi { font-family: system-ui, sans-serif; margin-bottom: 16px; display: flex; gap: 8px; }
        .aksi button { font: inherit; font-weight: 600; padding: 10px 18px; border-radius: 8px; border: 1px solid #123F8A; background: #123F8A; color: #fff; cursor: pointer; min-height: 44px; }
        .aksi button.sek { background: #fff; color: #123F8A; }
        @media print { .aksi { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="aksi">
        <button type="button" onclick="window.print()">Cetak Laporan</button>
        <button type="button" class="sek" onclick="window.close()">Tutup</button>
    </div>
    <div class="kop">
        <img src="{{ logo_url() }}" alt="Logo Universitas Gajah Putih">
        <div>
            <h1>{{ pengaturan('nama_lembaga') }}</h1>
            <p><strong>{{ pengaturan('nama_universitas') }}</strong></p>
            <p>{{ pengaturan('alamat_lembaga') }}</p>
        </div>
    </div>
    <h2>{{ $lq->modeTerbit() ? 'Rekap Surat Tugas Terbit' : 'Rekap Permohonan Surat Tugas' }}</h2>
    <p class="sub">{{ $lq->uraianFilter() }}</p>
    <p class="ringkas">Jumlah: <strong>{{ $stat['total'] }}</strong> (Penelitian {{ $stat['penelitian'] }}, Pengabdian {{ $stat['pengabdian'] }})
        @if ($stat['rata_lama_proses'] !== null) · Rata-rata lama proses: <strong>{{ str_replace('.', ',', $stat['rata_lama_proses']) }} hari</strong>@endif</p>
    @include('laporan._tabel-cetak')
    <div class="ttd">
        <p>{{ pengaturan('kota_terbit') }}, {{ tgl_indo(now()) }}<br>{{ pengaturan('jabatan_penandatangan') }},</p>
        <br><br><br>
        <p><strong><u>{{ pengaturan('nama_penandatangan') }}</u></strong>@if (pengaturan('nidn_penandatangan'))<br>NIDN. {{ pengaturan('nidn_penandatangan') }}@endif</p>
    </div>
    <script>window.addEventListener('load', () => setTimeout(() => window.print(), 300));</script>
</body>
</html>
