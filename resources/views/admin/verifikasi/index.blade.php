<x-layouts.app judul="Antrean Verifikasi" :breadcrumb="['Antrean Verifikasi' => null]">
    <x-judul-halaman judul="Antrean Verifikasi" sub="Permohonan berstatus Diajukan, diurutkan dari yang terlama menunggu." />

    <x-kartu padat>
        <form method="GET" class="flex flex-col gap-3 border-b border-netral-200 p-4 sm:flex-row sm:items-end sm:p-5" data-tanpa-memuat>
            <div class="flex-1">
                <label for="q" class="label-input">Cari</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" /></span>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama/NIDN dosen, judul, kode" class="kolom-input pl-10">
                </div>
            </div>
            <x-pilihan name="jenis" label="Jenis" :opsi="['Penelitian' => 'Penelitian', 'Pengabdian' => 'Pengabdian']" :value="request('jenis')" kosong="Semua jenis" class="sm:w-48" />
            <div class="flex gap-2">
                <x-tombol ikon="filter" class="flex-1">Terapkan</x-tombol>
                @if (request()->hasAny(['q', 'jenis']))
                    <x-tombol :href="route('admin.verifikasi.index')" varian="sekunder" ikon="rotate-ccw">Atur Ulang</x-tombol>
                @endif
            </div>
        </form>

        @if ($permohonan->isEmpty())
            <x-kosong judul="Antrean verifikasi kosong" pesan="Tidak ada permohonan yang menunggu pemeriksaan saat ini." ikon="check-circle" />
        @else
            <x-tabel label="Antrean verifikasi">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-5 py-3">Diajukan</th>
                        <th scope="col" class="px-3 py-3">Dosen</th>
                        <th scope="col" class="px-3 py-3">Judul</th>
                        <th scope="col" class="px-3 py-3">Jenis</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </x-slot:kepala>
                <x-slot:seluler>
                    @foreach ($permohonan as $p)
                        <article class="p-4">
                            <div class="flex items-center justify-between gap-2 text-sm text-netral-600">
                                <span>{{ $p->kode_permohonan }}</span><span>{{ $p->diajukan_at?->locale('id')->diffForHumans() }}</span>
                            </div>
                            <h3 class="mt-1.5 font-bold leading-snug">{{ $p->judul_kegiatan }}</h3>
                            <p class="mt-1 text-sm text-netral-600">{{ $p->dosen->nama_lengkap }} · {{ $p->jenis_kegiatan }}</p>
                            <x-tombol :href="route('admin.verifikasi.show', $p)" ukuran="sm" ikon="clipboard-check" penuh class="mt-3">Periksa</x-tombol>
                        </article>
                    @endforeach
                </x-slot:seluler>
                @foreach ($permohonan as $p)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span class="block">{{ tgl_indo($p->diajukan_at, true) }}</span>
                            <span class="text-xs text-netral-600">{{ $p->diajukan_at?->locale('id')->diffForHumans() }}</span>
                        </td>
                        <td class="px-3 py-3.5"><span class="block font-semibold">{{ $p->dosen->nama_lengkap }}</span><span class="text-sm text-netral-600">{{ $p->dosen->program_studi }}</span></td>
                        <td class="max-w-sm px-3 py-3.5"><span class="line-clamp-2">{{ $p->judul_kegiatan }}</span><span class="text-xs text-netral-600">{{ $p->kode_permohonan }}</span></td>
                        <td class="px-3 py-3.5">{{ $p->jenis_kegiatan }}</td>
                        <td class="px-5 py-3.5 text-right"><x-tombol :href="route('admin.verifikasi.show', $p)" ukuran="sm" ikon="clipboard-check">Periksa</x-tombol></td>
                    </tr>
                @endforeach
            </x-tabel>
            <div class="border-t border-netral-200 p-4">{{ $permohonan->links() }}</div>
        @endif
    </x-kartu>
</x-layouts.app>
