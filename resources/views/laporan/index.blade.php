@php
    $f = $lq->filter;
    $q = request()->except(['page', 'per_halaman']);
    $statusOpsi = ['terbit' => 'Surat Terbit', 'semua' => 'Semua status'] + \App\Enums\StatusPermohonan::pilihan();
    unset($statusOpsi['draft']);
@endphp
<x-layouts.app judul="Laporan" :breadcrumb="['Laporan' => null]">
    <x-judul-halaman judul="Laporan dan Rekap" sub="Rekap surat tugas dan permohonan untuk keperluan laporan dan akreditasi.">
        <x-slot:aksi>
            <x-tombol :href="route($prefix.'.laporan.pdf', $q)" varian="sekunder" ikon="file-text">Ekspor PDF</x-tombol>
            <x-tombol :href="route($prefix.'.laporan.excel', $q)" varian="sekunder" ikon="file-sheet">Ekspor Excel</x-tombol>
            <x-tombol :href="route($prefix.'.laporan.cetak', $q)" target="_blank" varian="sekunder" ikon="printer">Cetak</x-tombol>
        </x-slot:aksi>
    </x-judul-halaman>

    {{-- Panel filter (dapat dilipat di HP) --}}
    <x-kartu class="mb-6" padat x-data="{ buka: window.innerWidth >= 768 }">
        <button type="button" @click="buka = !buka" :aria-expanded="buka" class="flex min-h-14 w-full items-center justify-between px-5 text-left sm:px-6 md:pointer-events-none">
            <span class="flex items-center gap-2 font-bold text-ugp-900"><x-ikon nama="filter" class="text-ugp-700" /> Filter Laporan</span>
            <x-ikon nama="chevron-down" class="transition md:hidden" ::class="buka && 'rotate-180'" />
        </button>
        <form method="GET" x-show="buka" x-transition.opacity.duration.150ms class="border-t border-netral-200 px-5 py-5 sm:px-6" data-tanpa-memuat>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-tanggal name="dari" label="Dari tanggal" :value="$f['dari'] ?? null" />
                <x-tanggal name="sampai" label="Sampai tanggal" :value="$f['sampai'] ?? null" />
                <x-pilihan name="tahun_akademik" label="Tahun Akademik" :opsi="$daftarTahun->pluck('nama', 'id')->all()" :value="$f['tahun_akademik'] ?? null" kosong="Semua tahun" />
                <x-pilihan name="jenis" label="Jenis Kegiatan" :opsi="['Penelitian' => 'Penelitian', 'Pengabdian' => 'Pengabdian']" :value="$f['jenis'] ?? null" kosong="Semua jenis" />
                <x-pilihan name="status" label="Status" :opsi="$statusOpsi" :value="$f['status']" />
                <x-pilihan name="prodi" label="Program Studi" :opsi="$daftarProdi->all()" :value="$f['prodi'] ?? null" kosong="Semua program studi" />
                <x-pilihan name="dosen" label="Dosen" :opsi="$daftarDosen->pluck('nama_lengkap', 'id')->all()" :value="$f['dosen'] ?? null" kosong="Semua dosen" />
                <div class="flex items-end gap-2">
                    <x-tombol ikon="filter" class="flex-1">Terapkan</x-tombol>
                    <x-tombol :href="route($prefix.'.laporan')" varian="sekunder" ikon="rotate-ccw" aria-label="Atur ulang filter"></x-tombol>
                </div>
            </div>
        </form>
    </x-kartu>

    {{-- Ringkasan angka --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-kartu-statistik :label="$lq->modeTerbit() ? 'Total Surat Terbit' : 'Total Permohonan'" :nilai="$stat['total']" ikon="file-text" />
        <x-kartu-statistik label="Penelitian" :nilai="$stat['penelitian']" ikon="flask" warna="biru" />
        <x-kartu-statistik label="Pengabdian (PkM)" :nilai="$stat['pengabdian']" ikon="sprout" warna="hijau" />
        <x-kartu-statistik label="Rata-rata Lama Proses" :nilai="$stat['rata_lama_proses'] !== null ? str_replace('.', ',', $stat['rata_lama_proses']).' hari' : '—'" ikon="clock" warna="emas" ket="Dari diajukan hingga terbit" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-kartu judul="Jumlah per Bulan" ikon="chart">
            @if (count($stat['per_bulan']))
                <div class="h-64">
                    <canvas data-grafik="{{ json_encode(['jenis' => 'bar', 'label' => array_keys($stat['per_bulan']->all()), 'data' => [['label' => 'Jumlah', 'nilai' => array_values($stat['per_bulan']->all()), 'warna' => '#123F8A']]]) }}"
                        role="img" aria-label="Grafik jumlah per bulan"></canvas>
                </div>
            @else
                <p class="py-8 text-center text-netral-600">Tidak ada data pada filter ini.</p>
            @endif
        </x-kartu>
        <x-kartu judul="Jumlah per Status" ikon="list">
            <dl class="divide-y divide-netral-200">
                @forelse ($stat['per_status'] as $label => $n)
                    <x-rincian :label="$label"><span class="font-bold tabular-nums">{{ $n }}</span></x-rincian>
                @empty
                    <p class="py-8 text-center text-netral-600">Tidak ada data.</p>
                @endforelse
            </dl>
        </x-kartu>
    </div>

    <x-kartu :judul="$lq->modeTerbit() ? 'Rekap Surat Tugas Terbit' : 'Rekap Permohonan'" :sub="$lq->uraianFilter()" ikon="file-check" class="mt-6" padat>
        @if ($data->isEmpty())
            <x-kosong judul="Tidak ada data" pesan="Ubah filter untuk melihat data lain." ikon="search" />
        @else
            <x-tabel label="Tabel rekap laporan" class="min-w-[960px]">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-4 py-3">No</th>
                        <th scope="col" class="px-3 py-3">Nomor Surat</th>
                        <th scope="col" class="px-3 py-3">Tanggal</th>
                        <th scope="col" class="px-3 py-3">Dosen / NIDN</th>
                        <th scope="col" class="px-3 py-3">Judul</th>
                        <th scope="col" class="px-3 py-3">Jenis</th>
                        <th scope="col" class="px-3 py-3">Lokasi</th>
                        <th scope="col" class="px-4 py-3">Periode</th>
                    </tr>
                </x-slot:kepala>
                @foreach ($data as $i => $p)
                    <tr>
                        <td class="px-4 py-3 tabular-nums">{{ $data->firstItem() + $i }}</td>
                        <td class="whitespace-nowrap px-3 py-3 font-semibold">{{ $p->suratTugas?->nomor_surat ?? '—' }}</td>
                        <td class="whitespace-nowrap px-3 py-3">{{ tgl_indo($p->suratTugas?->tanggal_terbit ?? $p->created_at, true) }}</td>
                        <td class="px-3 py-3"><span class="block font-medium">{{ $p->dosen->nama_lengkap }}</span><span class="text-sm text-netral-600">{{ $p->dosen->nidn }}</span></td>
                        <td class="max-w-xs px-3 py-3"><span class="line-clamp-2">{{ $p->judul_kegiatan }}</span>@unless ($lq->modeTerbit())<x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" class="mt-1" />@endunless</td>
                        <td class="px-3 py-3">{{ $p->jenis_kegiatan }}</td>
                        <td class="max-w-[12rem] px-3 py-3 text-sm">{{ $p->lokasi }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm">{{ rentang_tgl($p->tgl_mulai, $p->tgl_selesai) }}</td>
                    </tr>
                @endforeach
            </x-tabel>
            <div class="border-t border-netral-200 p-4">{{ $data->links() }}</div>
        @endif
    </x-kartu>
</x-layouts.app>
