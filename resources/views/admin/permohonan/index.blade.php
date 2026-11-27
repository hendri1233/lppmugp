<x-layouts.app judul="Semua Permohonan" :breadcrumb="['Semua Permohonan' => null]">
    <x-judul-halaman judul="Semua Permohonan" sub="Daftar lengkap seluruh permohonan dari semua dosen." />

    <x-kartu padat>
        <form method="GET" class="border-b border-netral-200 p-4 sm:p-5" data-tanpa-memuat x-data="{ buka: {{ request()->hasAny(['status', 'jenis', 'dari', 'sampai', 'dosen']) ? 'true' : 'false' }} }">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="q" class="label-input">Cari</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" /></span>
                        <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama/NIDN dosen, judul, kode, lokasi" class="kolom-input pl-10">
                    </div>
                </div>
                <div class="flex gap-2">
                    <x-tombol type="button" varian="sekunder" ikon="filter" @click="buka = !buka" ::aria-expanded="buka">Filter</x-tombol>
                    <x-tombol ikon="search" class="flex-1">Terapkan</x-tombol>
                </div>
            </div>
            <div x-show="buka" x-cloak class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <x-pilihan name="status" label="Status" :opsi="\App\Enums\StatusPermohonan::pilihan()" :value="request('status')" kosong="Semua status" />
                <x-pilihan name="jenis" label="Jenis" :opsi="['Penelitian' => 'Penelitian', 'Pengabdian' => 'Pengabdian']" :value="request('jenis')" kosong="Semua jenis" />
                <x-tanggal name="dari" label="Dari tanggal" :value="request('dari')" />
                <x-tanggal name="sampai" label="Sampai tanggal" :value="request('sampai')" />
                <x-pilihan name="dosen" label="Dosen" :opsi="$daftarDosen->pluck('nama_lengkap', 'id')->all()" :value="request('dosen')" kosong="Semua dosen" />
            </div>
            @if (request()->hasAny(['q', 'status', 'jenis', 'dari', 'sampai', 'dosen']))
                <a href="{{ route('admin.permohonan.index') }}" class="tautan mt-3 inline-flex min-h-9 items-center gap-1 text-sm"><x-ikon nama="rotate-ccw" class="size-4" /> Kosongkan semua filter</a>
            @endif
        </form>

        @if ($permohonan->isEmpty())
            <x-kosong judul="Tidak ada permohonan" pesan="Tidak ada data yang cocok dengan pencarian atau filter." ikon="search" />
        @else
            <x-tabel label="Daftar semua permohonan">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-5 py-3">Tanggal</th>
                        <th scope="col" class="px-3 py-3">Dosen</th>
                        <th scope="col" class="px-3 py-3">Judul</th>
                        <th scope="col" class="px-3 py-3">Jenis</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </x-slot:kepala>
                <x-slot:seluler>
                    @foreach ($permohonan as $p)
                        <article class="p-4">
                            <div class="flex items-start justify-between gap-2"><x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" /><span class="text-sm text-netral-600">{{ tgl_indo($p->created_at, true) }}</span></div>
                            <h3 class="mt-2 font-bold leading-snug">{{ $p->judul_kegiatan }}</h3>
                            <p class="mt-1 text-sm text-netral-600">{{ $p->dosen->nama_lengkap }} · {{ $p->jenis_kegiatan }}</p>
                            <x-tombol :href="route('admin.permohonan.show', $p)" varian="sekunder" ukuran="sm" ikon="eye" penuh class="mt-3">Detail</x-tombol>
                        </article>
                    @endforeach
                </x-slot:seluler>
                @foreach ($permohonan as $p)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3.5"><span class="block">{{ tgl_indo($p->created_at, true) }}</span><span class="text-xs text-netral-600">{{ $p->kode_permohonan }}</span></td>
                        <td class="px-3 py-3.5"><span class="block font-semibold">{{ $p->dosen->nama_lengkap }}</span><span class="text-sm text-netral-600">{{ $p->dosen->nidn }}</span></td>
                        <td class="max-w-sm px-3 py-3.5"><span class="line-clamp-2">{{ $p->judul_kegiatan }}</span></td>
                        <td class="px-3 py-3.5">{{ $p->jenis_kegiatan }}</td>
                        <td class="px-3 py-3.5"><x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" /></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            @if ($p->status === \App\Enums\StatusPermohonan::Diajukan)
                                <x-tombol :href="route('admin.verifikasi.show', $p)" ukuran="sm" ikon="clipboard-check">Periksa</x-tombol>
                            @elseif ($p->status === \App\Enums\StatusPermohonan::Disetujui && ! $p->suratTugas)
                                <x-tombol :href="route('admin.surat.terbitkan', $p)" ukuran="sm" ikon="file-check">Terbitkan</x-tombol>
                            @else
                                <x-tombol :href="route('admin.permohonan.show', $p)" varian="teks" ukuran="sm" ikon="eye">Detail</x-tombol>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
            <div class="border-t border-netral-200 p-4">{{ $permohonan->links() }}</div>
        @endif
    </x-kartu>
</x-layouts.app>
