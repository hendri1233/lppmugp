{{-- Tabel rekap untuk PDF & cetak (gaya inline sederhana) --}}
<table class="rekap">
    <thead>
        <tr>
            <th style="width:28px">No</th>
            <th>Nomor Surat</th>
            <th>Tanggal</th>
            <th>Nama Dosen</th>
            <th>NIDN</th>
            <th>Judul Kegiatan</th>
            <th>Jenis</th>
            <th>Lokasi</th>
            <th>Periode</th>
            @unless ($lq->modeTerbit())<th>Status</th>@endunless
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $i => $p)
            <tr>
                <td style="text-align:center">{{ $i + 1 }}</td>
                <td style="white-space:nowrap">{{ $p->suratTugas?->nomor_surat ?? '-' }}</td>
                <td style="white-space:nowrap">{{ tgl_indo($p->suratTugas?->tanggal_terbit ?? $p->created_at, true) }}</td>
                <td>{{ $p->dosen->nama_lengkap }}@if ($p->anggota->isNotEmpty())<br><span style="font-size:90%;color:#444">Anggota: {{ $p->anggota->pluck("nama")->implode(", ") }}</span>@endif</td>
                <td>{{ $p->dosen->nidn }}</td>
                <td>{{ $p->judul_kegiatan }}</td>
                <td>{{ $p->jenis_kegiatan }}</td>
                <td>{{ $p->lokasi }}</td>
                <td>{{ rentang_tgl($p->tgl_mulai, $p->tgl_selesai) }}</td>
                @unless ($lq->modeTerbit())<td>{{ $p->status->label() }}</td>@endunless
            </tr>
        @empty
            <tr><td colspan="10" style="text-align:center;padding:16px">Tidak ada data pada filter ini.</td></tr>
        @endforelse
    </tbody>
</table>
