<x-layouts.app judul="Riwayat Pengajuan" :breadcrumb="['Riwayat Pengajuan' => null]">
    <x-judul-halaman judul="Riwayat Pengajuan" sub="Semua permohonan surat tugas yang pernah Anda ajukan.">
        <x-slot:aksi>
            <x-tombol :href="route('dosen.permohonan.create')" ikon="plus">Ajukan Surat Tugas</x-tombol>
        </x-slot:aksi>
    </x-judul-halaman>

    <x-kartu padat>
        <form method="GET" class="flex flex-col gap-3 border-b border-netral-200 p-4 sm:flex-row sm:items-end sm:p-5" data-tanpa-memuat>
            <div class="flex-1">
                <label for="q" class="label-input">Cari</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" /></span>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Judul, kode, atau lokasi" class="kolom-input pl-10">
                </div>
            </div>
            <x-pilihan name="status" label="Status" :opsi="\App\Enums\StatusPermohonan::pilihan()" :value="request('status')" kosong="Semua status" class="sm:w-52" />
            <div class="flex gap-2">
                <x-tombol ikon="filter" class="flex-1">Terapkan</x-tombol>
                @if (request()->hasAny(['q', 'status']))
                    <x-tombol :href="route('dosen.permohonan.index')" varian="sekunder" ikon="rotate-ccw">Atur Ulang</x-tombol>
                @endif
            </div>
        </form>

        @if ($permohonan->isEmpty())
            @if (request()->hasAny(['q', 'status']))
                <x-kosong judul="Tidak ada hasil" pesan="Tidak ada permohonan yang cocok dengan pencarian atau filter Anda." ikon="search">
                    <x-tombol :href="route('dosen.permohonan.index')" varian="sekunder" ikon="rotate-ccw">Atur Ulang Filter</x-tombol>
                </x-kosong>
            @else
                <x-kosong judul="Belum ada pengajuan" pesan="Mulai dengan menekan Ajukan Surat Tugas." ikon="file-plus">
                    <x-tombol :href="route('dosen.permohonan.create')" ikon="plus">Ajukan Surat Tugas</x-tombol>
                </x-kosong>
            @endif
        @else
            <x-tabel label="Daftar riwayat pengajuan">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-5 py-3">Tanggal</th>
                        <th scope="col" class="px-3 py-3">Kode</th>
                        <th scope="col" class="px-3 py-3">Jenis</th>
                        <th scope="col" class="px-3 py-3">Judul</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </x-slot:kepala>
                <x-slot:seluler>
                    @foreach ($permohonan as $p)
                        <article class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" />
                                <span class="text-sm text-netral-600">{{ tgl_indo($p->created_at, true) }}</span>
                            </div>
                            <h3 class="mt-2 font-bold leading-snug text-netral-900">{{ $p->judul_kegiatan }}</h3>
                            @if ($p->id_user !== auth()->id())<p class="mt-1 text-sm font-semibold text-ugp-700">Sebagai anggota tim · Ketua: {{ $p->dosen->nama_lengkap }}</p>@endif
                            <p class="mt-1 text-sm text-netral-600">{{ $p->kode_permohonan }} · {{ $p->jenis_kegiatan }}</p>
                            <div class="mt-3 flex gap-2">
                                <x-tombol :href="route('dosen.permohonan.show', $p)" varian="sekunder" ukuran="sm" ikon="eye" class="flex-1">Detail</x-tombol>
                                @if ($p->suratTugas)
                                    <x-tombol :href="route('dosen.permohonan.surat', $p)" ukuran="sm" ikon="download" class="flex-1">Unduh</x-tombol>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </x-slot:seluler>
                @foreach ($permohonan as $p)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3.5 text-netral-600">{{ tgl_indo($p->created_at, true) }}</td>
                        <td class="whitespace-nowrap px-3 py-3.5 font-medium">{{ $p->kode_permohonan }}</td>
                        <td class="px-3 py-3.5">{{ $p->jenis_kegiatan }}</td>
                        <td class="max-w-md px-3 py-3.5"><span class="line-clamp-2">{{ $p->judul_kegiatan }}</span>@if ($p->id_user !== auth()->id())<span class="mt-1 inline-flex rounded-full bg-ugp-100 px-2 py-0.5 text-xs font-semibold text-ugp-700">Sebagai anggota · Ketua: {{ $p->dosen->nama_lengkap }}</span>@endif</td>
                        <td class="px-3 py-3.5"><x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" /></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <div class="inline-flex gap-1">
                                <x-tombol :href="route('dosen.permohonan.show', $p)" varian="teks" ukuran="sm" ikon="eye">Detail</x-tombol>
                                @if ($p->suratTugas)
                                    <x-tombol :href="route('dosen.permohonan.surat', $p)" varian="teks" ukuran="sm" ikon="download">Unduh</x-tombol>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
            <div class="border-t border-netral-200 p-4">{{ $permohonan->links() }}</div>
        @endif
    </x-kartu>
</x-layouts.app>
