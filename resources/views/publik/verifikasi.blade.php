<x-layouts.publik judul="Verifikasi Keaslian Surat">
    <section class="mx-auto max-w-2xl px-4 py-10 sm:px-6 sm:py-16">
        @if ($surat)
            @php $p = $surat->permohonan; @endphp
            <div class="overflow-hidden rounded-2xl border border-green-200 bg-white shadow-sm">
                <div class="flex flex-col items-center bg-status-disetujui-bg px-6 py-8 text-center">
                    <span class="flex size-16 items-center justify-center rounded-full bg-sukses text-white shadow-md">
                        <x-ikon nama="check" class="size-9" />
                    </span>
                    <h1 class="mt-4 text-2xl font-bold text-status-disetujui-fg">Dokumen SAH</h1>
                    <p class="mt-1 text-status-disetujui-fg/90">Surat tugas ini tercatat resmi di sistem LPPM Universitas Gajah Putih.</p>
                </div>
                <dl class="@container divide-y divide-netral-200 px-6 py-2">
                    <x-rincian label="Nomor Surat" ikon="file-text"><strong>{{ $surat->nomor_surat }}</strong></x-rincian>
                    <x-rincian label="Nama Dosen" ikon="user">{{ $p->dosen->nama_lengkap }}</x-rincian>
                    <x-rincian label="NIDN">{{ $p->dosen->nidn ?? '-' }}</x-rincian>
                    @if ($p->anggota->isNotEmpty())
                        <x-rincian label="Anggota Tim" ikon="users">
                            <ol class="list-decimal space-y-0.5 pl-5">
                                @foreach ($p->anggota as $a)<li>{{ $a->nama }}{{ $a->nidn ? ' (NIDN '.$a->nidn.')' : '' }}</li>@endforeach
                            </ol>
                        </x-rincian>
                    @endif
                    <x-rincian label="Jenis Kegiatan">{{ $p->jenisLabel() }}</x-rincian>
                    <x-rincian label="Judul Kegiatan">{{ $p->judul_kegiatan }}</x-rincian>
                    <x-rincian label="Lokasi" ikon="map-pin">{{ $p->lokasi }}</x-rincian>
                    <x-rincian label="Waktu Pelaksanaan" ikon="calendar">{{ rentang_tgl($p->tgl_mulai, $p->tgl_selesai) }}</x-rincian>
                    <x-rincian label="Tanggal Terbit">{{ tgl_indo($surat->tanggal_terbit) }}</x-rincian>
                    <x-rincian label="Ditandatangani oleh">{{ pengaturan('nama_penandatangan') }}<br><span class="text-sm text-netral-600">{{ pengaturan('jabatan_penandatangan') }}</span></x-rincian>
                </dl>
                <p class="border-t border-netral-200 bg-ugp-50 px-6 py-4 text-sm text-netral-600">
                    Pastikan data di atas sama dengan yang tercetak pada surat. Jika berbeda, surat tersebut patut diduga tidak asli. Hubungi LPPM UGP untuk konfirmasi.
                </p>
            </div>
        @else
            <div class="overflow-hidden rounded-2xl border border-red-200 bg-white text-center shadow-sm">
                <div class="flex flex-col items-center bg-status-ditolak-bg px-6 py-10">
                    <span class="flex size-16 items-center justify-center rounded-full bg-bahaya text-white shadow-md">
                        <x-ikon nama="x" class="size-9" />
                    </span>
                    <h1 class="mt-4 text-2xl font-bold text-status-ditolak-fg">Dokumen tidak ditemukan</h1>
                    <p class="mt-1 max-w-md text-status-ditolak-fg/90">Kode verifikasi tidak terdaftar di sistem LPPM UGP. Surat ini kemungkinan tidak sah atau kode QR rusak.</p>
                </div>
                <p class="px-6 py-5 text-sm text-netral-600">Silakan hubungi LPPM Universitas Gajah Putih untuk memastikan keaslian dokumen: {{ pengaturan('kontak_lembaga') }}</p>
            </div>
        @endif
    </section>
</x-layouts.publik>
