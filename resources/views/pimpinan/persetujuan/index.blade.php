<x-layouts.app judul="Menunggu Persetujuan" :breadcrumb="['Menunggu Persetujuan' => null]">
    <x-judul-halaman judul="Menunggu Persetujuan" sub="Permohonan yang telah diverifikasi Admin LPPM dan menunggu keputusan Anda." />

    <x-kartu padat>
        <form method="GET" class="flex gap-2 border-b border-netral-200 p-4 sm:p-5" data-tanpa-memuat>
            <label for="q" class="sr-only">Cari</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama dosen, judul, kode" class="kolom-input flex-1">
            <x-tombol ikon="search">Cari</x-tombol>
        </form>

        @if ($permohonan->isEmpty())
            <x-kosong judul="Tidak ada permohonan yang menunggu" pesan="Permohonan baru akan muncul di sini setelah diverifikasi Admin LPPM." ikon="check-circle" />
        @else
            <form method="POST" action="{{ route('pimpinan.persetujuan.massal') }}" id="form-massal"
                x-data="{ pilih: [], semua: false, toggleSemua() { this.pilih = this.semua ? @js($permohonan->pluck('id')->map(fn ($i) => (string) $i)) : [] } }">
                @csrf
                <div x-show="pilih.length" x-cloak class="flex flex-wrap items-center justify-between gap-2 border-b border-netral-200 bg-ugp-100 px-5 py-3">
                    <p class="font-semibold text-ugp-900"><span x-text="pilih.length"></span> permohonan dipilih</p>
                    <x-tombol type="button" varian="sukses" ukuran="sm" ikon="check" @click="$dispatch('buka-modal', 'setujui-massal')">Setujui yang Dipilih</x-tombol>
                </div>
                <x-tabel label="Permohonan menunggu persetujuan">
                    <x-slot:kepala>
                        <tr>
                            <th scope="col" class="w-12 px-5 py-3"><input type="checkbox" x-model="semua" @change="toggleSemua()" class="size-5 accent-ugp-700" aria-label="Pilih semua"></th>
                            <th scope="col" class="px-3 py-3">Kode</th>
                            <th scope="col" class="px-3 py-3">Dosen</th>
                            <th scope="col" class="px-3 py-3">Judul</th>
                            <th scope="col" class="px-3 py-3">Diverifikasi</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </x-slot:kepala>
                    <x-slot:seluler>
                        @foreach ($permohonan as $p)
                            <article class="p-4">
                                <div class="flex items-start gap-3">
                                    <input type="checkbox" value="{{ $p->id }}" x-model="pilih" class="mt-1 size-5 accent-ugp-700" aria-label="Pilih {{ $p->kode_permohonan }}">
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-bold leading-snug">{{ $p->judul_kegiatan }}</h3>
                                        <p class="mt-1 text-sm text-netral-600">{{ $p->dosen->nama_lengkap }} · {{ $p->jenis_kegiatan }}</p>
                                        <p class="text-sm text-netral-600">Diverifikasi {{ tgl_indo($p->diverifikasi_at, true) }}</p>
                                    </div>
                                </div>
                                <x-tombol :href="route('pimpinan.persetujuan.show', $p)" ukuran="sm" ikon="eye" penuh class="mt-3">Detail</x-tombol>
                            </article>
                        @endforeach
                    </x-slot:seluler>
                    @foreach ($permohonan as $p)
                        <tr>
                            <td class="px-5 py-3.5"><input type="checkbox" value="{{ $p->id }}" x-model="pilih" class="size-5 accent-ugp-700" aria-label="Pilih {{ $p->kode_permohonan }}"></td>
                            <td class="whitespace-nowrap px-3 py-3.5 font-medium">{{ $p->kode_permohonan }}</td>
                            <td class="px-3 py-3.5"><span class="block font-semibold">{{ $p->dosen->nama_lengkap }}</span><span class="text-sm text-netral-600">{{ $p->dosen->program_studi }}</span></td>
                            <td class="max-w-sm px-3 py-3.5"><span class="line-clamp-2">{{ $p->judul_kegiatan }}</span><span class="text-xs text-netral-600">{{ $p->jenis_kegiatan }}</span></td>
                            <td class="whitespace-nowrap px-3 py-3.5">{{ tgl_indo($p->diverifikasi_at, true) }}</td>
                            <td class="px-5 py-3.5 text-right"><x-tombol :href="route('pimpinan.persetujuan.show', $p)" ukuran="sm" ikon="eye">Detail</x-tombol></td>
                        </tr>
                    @endforeach
                </x-tabel>
                <template x-for="id in pilih" :key="id"><input type="hidden" name="pilih[]" :value="id"></template>
            </form>
            <div class="border-t border-netral-200 p-4">{{ $permohonan->links() }}</div>

            <div x-data="{ buka: false }" @buka-modal.window="if ($event.detail === 'setujui-massal') buka = true" @keydown.escape.window="buka = false">
                <template x-teleport="body">
                    <div x-show="buka" x-cloak class="fixed inset-0 z-[70] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="judul-massal">
                        <div class="absolute inset-0 bg-ugp-900/55" @click="buka = false"></div>
                        <div x-trap.noscroll="buka" class="relative w-full max-w-lg rounded-t-2xl bg-white p-6 shadow-xl sm:rounded-2xl">
                            <h2 id="judul-massal" class="text-lg font-bold text-ugp-900">Setujui semua permohonan yang dipilih?</h2>
                            <p class="mt-1 text-netral-600">Permohonan terpilih akan disetujui sekaligus dan Admin LPPM akan menerbitkan surat tugasnya.</p>
                            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                <x-tombol type="button" varian="sekunder" @click="buka = false">Batal</x-tombol>
                                <x-tombol form="form-massal" varian="sukses" ikon="check">Ya, Setujui</x-tombol>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        @endif
    </x-kartu>
</x-layouts.app>
