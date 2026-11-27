@props(['p', 'tampilDosen' => true])
<dl class="divide-y divide-netral-200">
    @if ($tampilDosen)
        <x-rincian label="Dosen Pengusul" ikon="user">
            <span class="font-semibold">{{ $p->dosen->nama_lengkap }}</span>
            <span class="block text-sm text-netral-600">NIDN {{ $p->dosen->nidn ?? '-' }} · {{ $p->dosen->program_studi ?? '-' }}{{ $p->dosen->jabatan_fungsional ? ' · '.$p->dosen->jabatan_fungsional : '' }}</span>
        </x-rincian>
    @endif
    <x-rincian label="Tim Pelaksana" ikon="users">
        @if ($p->anggota->isEmpty() && $tampilDosen)
            <span class="text-netral-600">Tanpa anggota (pengusul saja)</span>
        @else
            <x-daftar-tim :p="$p" />
        @endif
    </x-rincian>
    <x-rincian label="Kode Permohonan">{{ $p->kode_permohonan }}</x-rincian>
    <x-rincian label="Jenis Kegiatan">
        <span class="inline-flex items-center gap-1.5 font-semibold">
            <x-ikon :nama="$p->jenis_kegiatan === 'Penelitian' ? 'flask' : 'sprout'" class="size-4 text-ugp-700" /> {{ $p->jenisLabel() }}
        </span>
    </x-rincian>
    <x-rincian label="Judul Kegiatan"><span class="font-semibold">{{ $p->judul_kegiatan }}</span></x-rincian>
    <x-rincian label="Lokasi" ikon="map-pin">{{ $p->lokasi }}</x-rincian>
    <x-rincian label="Waktu Pelaksanaan" ikon="calendar">
        {{ rentang_tgl($p->tgl_mulai, $p->tgl_selesai) }}
        <span class="text-sm text-netral-600">({{ $p->tgl_mulai->diffInDays($p->tgl_selesai) + 1 }} hari)</span>
    </x-rincian>
    <x-rincian label="Tujuan Singkat">{{ $p->tujuan ?: '—' }}</x-rincian>
    <x-rincian label="Tanggal Diajukan">{{ $p->diajukan_at ? tgl_indo($p->diajukan_at, false, true) : 'Belum dikirim' }}</x-rincian>
    @if ($p->suratTugas)
        <x-rincian label="Nomor Surat" ikon="file-check"><span class="font-semibold text-status-disetujui-fg">{{ $p->suratTugas->nomor_surat }}</span> · {{ tgl_indo($p->suratTugas->tanggal_terbit) }}</x-rincian>
    @endif
</dl>
