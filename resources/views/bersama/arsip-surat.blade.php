<x-layouts.app :judul="$judul" :breadcrumb="[$judul => null]">
    <x-judul-halaman :judul="$judul" sub="Seluruh surat tugas yang telah diterbitkan beserta nomor dan tautan verifikasinya." />

    <x-kartu padat>
        <form method="GET" class="grid gap-3 border-b border-netral-200 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-[2fr_1fr_1fr_1fr_auto] lg:items-end" data-tanpa-memuat>
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="q" class="label-input">Cari</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" /></span>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nomor surat, dosen, judul" class="kolom-input pl-10">
                </div>
            </div>
            <x-pilihan name="jenis" label="Jenis" :opsi="['Penelitian' => 'Penelitian', 'Pengabdian' => 'Pengabdian']" :value="request('jenis')" kosong="Semua jenis" />
            <x-tanggal name="dari" label="Terbit dari" :value="request('dari')" />
            <x-tanggal name="sampai" label="Terbit sampai" :value="request('sampai')" />
            <div class="flex gap-2">
                <x-tombol ikon="filter" class="flex-1">Terapkan</x-tombol>
                @if (request()->hasAny(['q', 'jenis', 'dari', 'sampai']))
                    <x-tombol :href="route($ruteIni)" varian="sekunder" ikon="rotate-ccw" aria-label="Atur ulang filter"></x-tombol>
                @endif
            </div>
        </form>

        @if ($surat->isEmpty())
            <x-kosong judul="Belum ada surat terbit" pesan="Surat tugas yang sudah diterbitkan akan tampil di sini." ikon="archive" />
        @else
            <x-tabel label="Daftar surat tugas terbit">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-5 py-3">Nomor Surat</th>
                        <th scope="col" class="px-3 py-3">Tanggal</th>
                        <th scope="col" class="px-3 py-3">Dosen</th>
                        <th scope="col" class="px-3 py-3">Judul</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </x-slot:kepala>
                <x-slot:seluler>
                    @foreach ($surat as $s)
                        <article class="p-4">
                            <p class="font-bold text-ugp-900">{{ $s->nomor_surat }}</p>
                            <p class="text-sm text-netral-600">{{ tgl_indo($s->tanggal_terbit) }} · {{ $s->permohonan->jenis_kegiatan }}</p>
                            <p class="mt-1.5 font-medium leading-snug">{{ $s->permohonan->judul_kegiatan }}</p>
                            <p class="text-sm text-netral-600">{{ $s->permohonan->dosen->nama_lengkap }}</p>
                            <div class="mt-3 flex gap-2">
                                <x-tombol :href="route(auth()->user()->role.'.permohonan.show', $s->permohonan)" varian="sekunder" ukuran="sm" ikon="eye" class="flex-1">Detail</x-tombol>
                                <x-tombol :href="route('berkas.surat', $s->permohonan)" ukuran="sm" ikon="download" class="flex-1">Unduh</x-tombol>
                            </div>
                        </article>
                    @endforeach
                </x-slot:seluler>
                @foreach ($surat as $s)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-ugp-900">{{ $s->nomor_surat }}</td>
                        <td class="whitespace-nowrap px-3 py-3.5">{{ tgl_indo($s->tanggal_terbit, true) }}</td>
                        <td class="px-3 py-3.5"><span class="block font-medium">{{ $s->permohonan->dosen->nama_lengkap }}</span><span class="text-sm text-netral-600">{{ $s->permohonan->jenis_kegiatan }}</span></td>
                        <td class="max-w-sm px-3 py-3.5"><span class="line-clamp-2">{{ $s->permohonan->judul_kegiatan }}</span></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <div class="inline-flex gap-1">
                                <x-tombol :href="route(auth()->user()->role.'.permohonan.show', $s->permohonan)" varian="teks" ukuran="sm" ikon="eye">Detail</x-tombol>
                                <x-tombol :href="route('berkas.surat', $s->permohonan)" varian="teks" ukuran="sm" ikon="download">Unduh</x-tombol>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
            <div class="border-t border-netral-200 p-4">{{ $surat->links() }}</div>
        @endif
    </x-kartu>
</x-layouts.app>
