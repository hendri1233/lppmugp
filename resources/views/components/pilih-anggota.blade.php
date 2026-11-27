{{-- Pemilihan anggota tim: dosen terdaftar (cari) atau ketik manual --}}
@props(['daftarDosen', 'anggotaAwal', 'maks' => \App\Http\Requests\PermohonanRequest::MAKS_ANGGOTA])
@php
    // Saat validasi gagal, pulihkan isian sebelumnya
    $awal = old('anggota') !== null
        ? collect(old('anggota'))->map(fn ($a) => [
            'id_user' => filled($a['id_user'] ?? null) ? (int) $a['id_user'] : null,
            'nama' => $a['nama'] ?? '', 'nidn' => $a['nidn'] ?? '', 'program_studi' => $a['program_studi'] ?? '',
        ])->values()
        : $anggotaAwal;
    $galatAnggota = collect($errors->getMessages())->filter(fn ($v, $k) => str_starts_with($k, 'anggota'))->flatten()->unique();
@endphp
<div x-data="anggotaTim(@js($daftarDosen), @js($awal), {{ (int) $maks }})">
    <div class="flex flex-wrap items-end justify-between gap-2">
        <div>
            <span class="label-input mb-0" id="label-anggota">Anggota Tim <span class="font-normal text-netral-600">(opsional)</span></span>
            <p class="text-sm text-netral-600">Anda tercatat otomatis sebagai <strong>Ketua</strong>. Tambahkan dosen lain yang ikut dalam kegiatan ini.</p>
        </div>
        <span class="text-sm text-netral-600" aria-live="polite"><span x-text="anggota.length"></span>/{{ $maks }} anggota</span>
    </div>

    {{-- Daftar anggota terpilih --}}
    <ol class="mt-3 space-y-2" aria-labelledby="label-anggota">
        <template x-for="(a, i) in anggota" :key="a.kunci">
            <li class="rounded-xl border border-netral-200 bg-white p-3 sm:p-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full bg-ugp-100 text-sm font-bold text-ugp-700" x-text="i + 1"></span>

                    {{-- Dosen terdaftar --}}
                    <template x-if="a.id_user">
                        <div class="min-w-0 flex-1">
                            <input type="hidden" :name="`anggota[${i}][id_user]`" :value="a.id_user">
                            <p class="font-semibold text-netral-900" x-text="a.nama"></p>
                            <p class="text-sm text-netral-600">
                                <span x-text="a.nidn ? 'NIDN ' + a.nidn : 'NIDN -'"></span>
                                <span x-show="a.program_studi" x-text="' · ' + a.program_studi"></span>
                                <span class="ml-1 inline-flex items-center gap-1 rounded-full bg-status-disetujui-bg px-2 py-0.5 text-xs font-semibold text-status-disetujui-fg">Terdaftar</span>
                            </p>
                        </div>
                    </template>

                    {{-- Diketik manual --}}
                    <template x-if="!a.id_user">
                        <div class="grid min-w-0 flex-1 gap-2 sm:grid-cols-[2fr_1fr_1.4fr]">
                            <div>
                                <label class="sr-only" :for="`anggota-nama-${i}`">Nama anggota</label>
                                <input :id="`anggota-nama-${i}`" data-nama-manual :name="`anggota[${i}][nama]`" x-model="a.nama" required minlength="3" maxlength="100"
                                    class="kolom-input" placeholder="Nama lengkap dan gelar *">
                            </div>
                            <div>
                                <label class="sr-only" :for="`anggota-nidn-${i}`">NIDN anggota</label>
                                <input :id="`anggota-nidn-${i}`" :name="`anggota[${i}][nidn]`" x-model="a.nidn" inputmode="numeric" pattern="[0-9]{8,20}" maxlength="20"
                                    class="kolom-input" placeholder="NIDN (opsional)" title="NIDN berupa angka 8–20 digit">
                            </div>
                            <div>
                                <label class="sr-only" :for="`anggota-prodi-${i}`">Program studi / instansi anggota</label>
                                <input :id="`anggota-prodi-${i}`" :name="`anggota[${i}][program_studi]`" x-model="a.program_studi" maxlength="100"
                                    class="kolom-input" placeholder="Prodi / instansi (opsional)">
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="hapus(i)" class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-netral-600 hover:bg-red-50 hover:text-bahaya-tua"
                        :aria-label="'Hapus anggota ' + (a.nama || (i + 1))">
                        <x-ikon nama="trash" />
                    </button>
                </div>
            </li>
        </template>
    </ol>

    {{-- Tambah anggota --}}
    <div class="mt-3 flex flex-col gap-2 sm:flex-row" x-show="!penuh">
        <div class="relative flex-1" @click.outside="bukaHasil = false">
            <label for="cari-anggota" class="sr-only">Cari dosen terdaftar berdasarkan nama atau NIDN</label>
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" /></span>
            <input id="cari-anggota" type="text" x-model="cari" @focus="bukaHasil = true" @input="bukaHasil = true; sorot = 0" @keydown="tombol($event)"
                autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="hasil-anggota" :aria-expanded="bukaHasil"
                class="kolom-input pl-10" placeholder="Cari dosen terdaftar (nama atau NIDN)…">
            <ul id="hasil-anggota" x-show="bukaHasil" x-cloak role="listbox"
                class="absolute inset-x-0 top-full z-30 mt-1 max-h-72 overflow-y-auto rounded-xl border border-netral-200 bg-white py-1 shadow-xl">
                <template x-for="(d, j) in hasil" :key="d.id">
                    <li role="option" :aria-selected="j === sorot" @click="pilih(d)" @mouseenter="sorot = j"
                        class="cursor-pointer px-4 py-2.5" :class="j === sorot ? 'bg-ugp-100' : ''">
                        <p class="font-semibold text-netral-900" x-text="d.nama"></p>
                        <p class="text-sm text-netral-600" x-text="(d.nidn ? 'NIDN ' + d.nidn : 'NIDN -') + (d.prodi ? ' · ' + d.prodi : '')"></p>
                    </li>
                </template>
                <li x-show="!hasil.length" class="px-4 py-3 text-sm text-netral-600">
                    Dosen tidak ditemukan di sistem.
                    <button type="button" class="tautan" @click="tambahManual()">Tambahkan "<span x-text="cari"></span>" secara manual</button>
                </li>
            </ul>
        </div>
        <x-tombol type="button" varian="sekunder" ikon="plus" @click="tambahManual()">Tambah Manual</x-tombol>
    </div>
    <p x-show="penuh" x-cloak class="mt-3 text-sm text-netral-600">Jumlah anggota sudah mencapai batas maksimal ({{ $maks }} orang).</p>

    @if ($galatAnggota->isNotEmpty())
        <ul class="mt-2 space-y-1" role="alert">
            @foreach ($galatAnggota as $g)
                <li class="flex items-start gap-1.5 text-sm font-medium text-bahaya-tua"><x-ikon nama="alert-triangle" class="mt-0.5 size-4" /> {{ $g }}</li>
            @endforeach
        </ul>
    @endif
</div>
