<x-layouts.app judul="Data Master" :breadcrumb="['Data Master' => null]">
    <x-judul-halaman judul="Data Master" sub="Program studi/fakultas dan tahun akademik yang dipakai di formulir dan laporan." />

    <div x-data="{ tab: @js($tab) }">
        <div class="mb-5 flex gap-1 rounded-xl border border-netral-200 bg-white p-1 sm:inline-flex" role="tablist" aria-label="Jenis data master">
            <button type="button" role="tab" :aria-selected="tab === 'prodi'" @click="tab = 'prodi'"
                class="min-h-11 flex-1 rounded-lg px-4 font-semibold transition" :class="tab === 'prodi' ? 'bg-ugp-700 text-white' : 'text-netral-600 hover:bg-ugp-50'">Program Studi</button>
            <button type="button" role="tab" :aria-selected="tab === 'tahun'" @click="tab = 'tahun'"
                class="min-h-11 flex-1 rounded-lg px-4 font-semibold transition" :class="tab === 'tahun' ? 'bg-ugp-700 text-white' : 'text-netral-600 hover:bg-ugp-50'">Tahun Akademik</button>
        </div>

        {{-- Program studi --}}
        <div x-show="tab === 'prodi'" role="tabpanel" class="grid gap-6 lg:grid-cols-[1fr_2fr]">
            <x-kartu judul="Tambah Program Studi" ikon="plus">
                <form method="POST" action="{{ route('admin.master.prodi.simpan') }}" class="space-y-4">
                    @csrf
                    <x-input name="nama" label="Nama Program Studi" wajib maxlength="100" />
                    <x-input name="fakultas" label="Fakultas" wajib maxlength="100" list="daftar-fakultas" />
                    <datalist id="daftar-fakultas">@foreach ($prodi->pluck('fakultas')->unique() as $f)<option value="{{ $f }}">@endforeach</datalist>
                    <x-tombol ikon="save" penuh>Simpan</x-tombol>
                </form>
            </x-kartu>
            <x-kartu judul="Daftar Program Studi" ikon="graduation" padat>
                @forelse ($prodi->groupBy('fakultas') as $fak => $daftar)
                    <div class="border-b border-netral-200 px-5 py-2 text-sm font-bold uppercase tracking-wide text-netral-600 last:border-0 sm:px-6">{{ $fak }}</div>
                    <ul class="divide-y divide-netral-200 border-b border-netral-200">
                        @foreach ($daftar as $ps)
                            <li x-data="{ ubah: false }" class="px-5 py-3 sm:px-6">
                                <div x-show="!ubah" class="flex items-center justify-between gap-2">
                                    <span class="font-medium">{{ $ps->nama }}</span>
                                    <span class="flex gap-1">
                                        <x-tombol type="button" varian="teks" ukuran="sm" ikon="pencil" @click="ubah = true">Ubah</x-tombol>
                                        <x-tombol type="button" varian="teks" ukuran="sm" ikon="trash" class="text-bahaya-tua hover:bg-red-50" @click="$dispatch('buka-modal', 'hapus-prodi-{{ $ps->id }}')">Hapus</x-tombol>
                                    </span>
                                </div>
                                <form x-show="ubah" x-cloak method="POST" action="{{ route('admin.master.prodi.ubah', $ps) }}" class="grid gap-2 sm:grid-cols-[1fr_1fr_auto]">
                                    @csrf @method('PUT')
                                    <label class="sr-only" for="nama-{{ $ps->id }}">Nama program studi</label>
                                    <input id="nama-{{ $ps->id }}" name="nama" value="{{ $ps->nama }}" class="kolom-input" required>
                                    <label class="sr-only" for="fak-{{ $ps->id }}">Fakultas</label>
                                    <input id="fak-{{ $ps->id }}" name="fakultas" value="{{ $ps->fakultas }}" class="kolom-input" required>
                                    <div class="flex gap-1"><x-tombol ukuran="sm" ikon="save">Simpan</x-tombol><x-tombol type="button" varian="teks" ukuran="sm" @click="ubah = false">Batal</x-tombol></div>
                                </form>
                                <x-modal-konfirmasi :id="'hapus-prodi-'.$ps->id" judul="Hapus program studi?" :pesan="'Program studi '.$ps->nama.' akan dihapus dari daftar pilihan.'"
                                    :aksi="route('admin.master.prodi.hapus', $ps)" metode="DELETE" tombol="Hapus" varian="bahaya" ikon="trash" warna-ikon="merah" />
                            </li>
                        @endforeach
                    </ul>
                @empty
                    <x-kosong judul="Belum ada program studi" ikon="graduation" />
                @endforelse
            </x-kartu>
        </div>

        {{-- Tahun akademik --}}
        <div x-show="tab === 'tahun'" x-cloak role="tabpanel" class="grid gap-6 lg:grid-cols-[1fr_2fr]">
            <x-kartu judul="Tambah Tahun Akademik" ikon="plus">
                <form method="POST" action="{{ route('admin.master.tahun.simpan') }}" class="space-y-4">
                    @csrf
                    <x-input name="nama" label="Tahun Akademik" wajib placeholder="2026/2027" maxlength="20" id="f-nama-tahun" />
                    <x-tanggal name="tanggal_mulai" label="Tanggal Mulai" wajib />
                    <x-tanggal name="tanggal_selesai" label="Tanggal Selesai" wajib />
                    <label class="flex min-h-11 items-center gap-3"><input type="checkbox" name="aktif" value="1" class="size-5 accent-ugp-700"> Jadikan tahun akademik aktif</label>
                    <x-tombol ikon="save" penuh>Simpan</x-tombol>
                </form>
            </x-kartu>
            <x-kartu judul="Daftar Tahun Akademik" ikon="calendar" padat>
                <ul class="divide-y divide-netral-200">
                    @forelse ($tahun as $t)
                        <li x-data="{ ubah: false }" class="px-5 py-3.5 sm:px-6">
                            <div x-show="!ubah" class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold">{{ $t->nama }}
                                        @if ($t->aktif)<span class="ml-1 rounded-full bg-emas-100 px-2 py-0.5 text-xs font-bold text-emas-600">Aktif</span>@endif
                                    </p>
                                    <p class="text-sm text-netral-600">{{ tgl_indo($t->tanggal_mulai) }} – {{ tgl_indo($t->tanggal_selesai) }}</p>
                                </div>
                                <span class="flex gap-1">
                                    <x-tombol type="button" varian="teks" ukuran="sm" ikon="pencil" @click="ubah = true">Ubah</x-tombol>
                                    <x-tombol type="button" varian="teks" ukuran="sm" ikon="trash" class="text-bahaya-tua hover:bg-red-50" @click="$dispatch('buka-modal', 'hapus-tahun-{{ $t->id }}')">Hapus</x-tombol>
                                </span>
                            </div>
                            <form x-show="ubah" x-cloak method="POST" action="{{ route('admin.master.tahun.ubah', $t) }}" class="grid gap-2 sm:grid-cols-2">
                                @csrf @method('PUT')
                                <input name="nama" value="{{ $t->nama }}" class="kolom-input" required aria-label="Tahun akademik">
                                <label class="flex min-h-11 items-center gap-2"><input type="checkbox" name="aktif" value="1" class="size-5 accent-ugp-700" @checked($t->aktif)> Aktif</label>
                                <input type="date" name="tanggal_mulai" value="{{ $t->tanggal_mulai->format('Y-m-d') }}" class="kolom-input" required aria-label="Tanggal mulai">
                                <input type="date" name="tanggal_selesai" value="{{ $t->tanggal_selesai->format('Y-m-d') }}" class="kolom-input" required aria-label="Tanggal selesai">
                                <div class="flex gap-1 sm:col-span-2"><x-tombol ukuran="sm" ikon="save">Simpan</x-tombol><x-tombol type="button" varian="teks" ukuran="sm" @click="ubah = false">Batal</x-tombol></div>
                            </form>
                            <x-modal-konfirmasi :id="'hapus-tahun-'.$t->id" judul="Hapus tahun akademik?" :pesan="'Tahun akademik '.$t->nama.' akan dihapus.'"
                                :aksi="route('admin.master.tahun.hapus', $t)" metode="DELETE" tombol="Hapus" varian="bahaya" ikon="trash" warna-ikon="merah" />
                        </li>
                    @empty
                        <li><x-kosong judul="Belum ada tahun akademik" ikon="calendar" /></li>
                    @endforelse
                </ul>
            </x-kartu>
        </div>
    </div>
</x-layouts.app>
