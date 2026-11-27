<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Surat Tugas</title>
    <style>
        @page { margin: 14mm 12mm; }
        body { font-family: 'Times New Roman', serif; font-size: 10.5px; color: #111; }
        .kop { border-bottom: 3px double #0B2A5B; padding-bottom: 8px; margin-bottom: 10px; }
        .kop td { vertical-align: middle; }
        .kop h1 { font-size: 15px; margin: 0; text-transform: uppercase; }
        .kop p { margin: 1px 0 0; font-size: 10px; }
        h2 { text-align: center; font-size: 13px; margin: 4px 0 2px; text-transform: uppercase; }
        .sub { text-align: center; margin: 0 0 8px; font-size: 10px; }
        table.rekap { width: 100%; border-collapse: collapse; }
        table.rekap th, table.rekap td { border: 0.6px solid #555; padding: 3px 4px; vertical-align: top; text-align: left; }
        table.rekap th { background: #E6EEFB; }
        .ttd { margin-top: 18px; width: 240px; margin-left: auto; }
        .kaki { position: fixed; bottom: -8mm; left: 0; right: 0; font-size: 8.5px; color: #555; }
    </style>
</head>
<body>
    <table class="kop" width="100%">
        <tr>
            <td style="width:62px">@if (logo_data_uri())<img src="{{ logo_data_uri() }}" style="width:56px;height:56px" alt="">@endif</td>
            <td>
                <h1>{{ pengaturan('nama_lembaga') }}</h1>
                <p><strong>{{ pengaturan('nama_universitas') }}</strong> · {{ pengaturan('alamat_lembaga') }}</p>
            </td>
        </tr>
    </table>
    <h2>{{ $lq->modeTerbit() ? 'Rekap Surat Tugas Terbit' : 'Rekap Permohonan Surat Tugas' }}</h2>
    <p class="sub">{{ $lq->uraianFilter() }}</p>
    <p>Jumlah: <strong>{{ $stat['total'] }}</strong> (Penelitian {{ $stat['penelitian'] }}, Pengabdian {{ $stat['pengabdian'] }})
        @if ($stat['rata_lama_proses'] !== null) · Rata-rata lama proses: <strong>{{ str_replace('.', ',', $stat['rata_lama_proses']) }} hari</strong>@endif</p>
    @include('laporan._tabel-cetak')
    <div class="ttd">
        <p>{{ pengaturan('kota_terbit') }}, {{ tgl_indo(now()) }}<br>{{ pengaturan('jabatan_penandatangan') }},</p>
        <br><br><br>
        <p><strong><u>{{ pengaturan('nama_penandatangan') }}</u></strong>@if (pengaturan('nidn_penandatangan'))<br>NIDN. {{ pengaturan('nidn_penandatangan') }}@endif</p>
    </div>
    <div class="kaki">Dicetak dari Sistem Surat Tugas LPPM UGP pada {{ tgl_indo(now(), false, true) }}</div>
</body>
</html>
