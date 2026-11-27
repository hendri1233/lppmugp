<x-layouts.app judul="Hasil Uji SUS" :breadcrumb="['Hasil Uji SUS' => null]">
    <x-judul-halaman judul="Hasil Uji Usability (SUS)" sub="Rekap jawaban kuesioner System Usability Scale dari pengguna.">
        <x-slot:aksi>
            <x-tombol :href="route('sus.form')" varian="sekunder" ikon="smile">Buka Kuesioner</x-tombol>
        </x-slot:aksi>
    </x-judul-halaman>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-kartu-statistik label="Jumlah Responden" :nilai="$responden->count()" ikon="users" />
        <x-kartu-statistik label="Skor Rata-rata" :nilai="$rata !== null ? number_format($rata, 1, ',', '.') : '—'" ikon="chart" warna="emas" :ket="$kategori ? 'Grade '.$kategori['grade'] : 'Target ≥ 68'" />
        <x-kartu-statistik label="Adjective" :nilai="$kategori ? explode(' (', $kategori['adjective'])[0] : '—'" ikon="smile" warna="hijau" :ket="$kategori ? $kategori['adjective'] : null" class="[&_p.text-2xl]:text-xl" />
        <x-kartu-statistik label="Acceptability" :nilai="$kategori ? explode(' (', $kategori['acceptability'])[0] : '—'" ikon="check-circle" :warna="$kategori && $rata >= 71 ? 'hijau' : 'oranye'" :ket="$kategori ? $kategori['acceptability'] : null" class="[&_p.text-2xl]:text-xl" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_2fr]">
        <x-kartu judul="Rata-rata per Peran" ikon="users">
            <dl class="divide-y divide-netral-200">
                @foreach (\App\Models\User::LABEL_ROLE as $k => $v)
                    <x-rincian :label="$v">{{ isset($rataPerPeran[$k]) ? number_format($rataPerPeran[$k], 1, ',', '.') : '—' }}</x-rincian>
                @endforeach
            </dl>
            <p class="mt-4 text-sm text-netral-600">Rumus: butir ganjil (skor − 1), butir genap (5 − skor), jumlah × 2,5. Rentang 0–100. Panduan lengkap: <code>PANDUAN_UJI_SUS.md</code>.</p>
        </x-kartu>
        <x-kartu judul="Data Responden" ikon="list" padat>
            <x-tabel label="Jawaban responden SUS">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-5 py-3">Responden</th>
                        @foreach (range(1, 10) as $i)<th scope="col" class="px-1.5 py-3 text-center">P{{ $i }}</th>@endforeach
                        <th scope="col" class="px-3 py-3 text-center">Skor</th>
                        <th scope="col" class="px-5 py-3"><span class="sr-only">Aksi</span></th>
                    </tr>
                </x-slot:kepala>
                @forelse ($responden as $r)
                    <tr>
                        <td class="px-5 py-3"><span class="block font-medium">{{ $r->nama_responden }}</span><span class="text-xs text-netral-600">{{ \App\Models\User::LABEL_ROLE[$r->peran] }} · {{ tgl_indo($r->created_at, true) }}</span></td>
                        @foreach (range(1, 10) as $i)<td class="px-1.5 py-3 text-center tabular-nums">{{ $r->jawaban[$i] ?? '-' }}</td>@endforeach
                        <td class="px-3 py-3 text-center font-bold tabular-nums text-ugp-900">{{ number_format($r->skor, 1, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right">
                            <x-tombol type="button" varian="teks" ukuran="sm" class="text-bahaya-tua" @click="$dispatch('buka-modal', 'hapus-sus-{{ $r->id }}')" aria-label="Hapus responden {{ $r->nama_responden }}"><x-ikon nama="trash" class="size-4" /></x-tombol>
                            <x-modal-konfirmasi :id="'hapus-sus-'.$r->id" judul="Hapus data responden?" :aksi="route('admin.sus.hapus', $r)" metode="DELETE" tombol="Hapus" varian="bahaya" ikon="trash" warna-ikon="merah" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="13"><x-kosong judul="Belum ada responden" pesan="Bagikan tautan kuesioner kepada pengguna setelah sesi uji." ikon="smile" /></td></tr>
                @endforelse
            </x-tabel>
        </x-kartu>
    </div>
</x-layouts.app>
