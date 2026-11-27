<table>
    <tr><td colspan="14"><strong>{{ $lq->modeTerbit() ? 'REKAP SURAT TUGAS TERBIT' : 'REKAP PERMOHONAN SURAT TUGAS' }} - LPPM UNIVERSITAS GAJAH PUTIH</strong></td></tr>
    <tr><td colspan="14">{{ $lq->uraianFilter() }}</td></tr>
    <tr><td colspan="14">Dicetak: {{ tgl_indo(now(), false, true) }}</td></tr>
    <tr>
        <th>No</th>
        <th>Nomor Surat</th>
        <th>Tanggal Terbit</th>
        <th>Kode Permohonan</th>
        <th>Nama Dosen (Ketua)</th>
        <th>NIDN</th>
        <th>Program Studi</th>
        <th>Anggota Tim</th>
        <th>Judul Kegiatan</th>
        <th>Jenis</th>
        <th>Lokasi</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>Status</th>
    </tr>
    @foreach ($data as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->suratTugas?->nomor_surat ?? '-' }}</td>
            <td>{{ $p->suratTugas ? $p->suratTugas->tanggal_terbit->format('d/m/Y') : '-' }}</td>
            <td>{{ $p->kode_permohonan }}</td>
            <td>{{ $p->dosen->nama_lengkap }}</td>
            <td>{{ $p->dosen->nidn }}</td>
            <td>{{ $p->dosen->program_studi }}</td>
            <td>{{ $p->anggota->map(fn ($a) => $a->nama.($a->nidn ? " (".$a->nidn.")" : ""))->implode("; ") ?: "-" }}</td>
            <td>{{ $p->judul_kegiatan }}</td>
            <td>{{ $p->jenis_kegiatan }}</td>
            <td>{{ $p->lokasi }}</td>
            <td>{{ $p->tgl_mulai->format('d/m/Y') }}</td>
            <td>{{ $p->tgl_selesai->format('d/m/Y') }}</td>
            <td>{{ $p->suratTugas ? 'Surat Terbit' : $p->status->label() }}</td>
        </tr>
    @endforeach
</table>
