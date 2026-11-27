<x-layouts.app judul="Dasbor Admin">
    <x-judul-halaman judul="Dasbor Admin LPPM" :sub="'Selamat datang, '.auth()->user()->nama_lengkap.'. Berikut ringkasan permohonan surat tugas.'">
        <x-slot:aksi>
            <x-tombol :href="route('admin.verifikasi.index')" ukuran="lg" ikon="clipboard-check">Buka Antrean Verifikasi</x-tombol>
        </x-slot:aksi>
    </x-judul-halaman>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-kartu-statistik label="Total Pengajuan Masuk" :nilai="$statistik['masuk']" ikon="inbox" warna="biru" :href="route('admin.permohonan.index')" />
        <x-kartu-statistik label="Antrean Verifikasi" :nilai="$statistik['antrean']" ikon="clipboard-check" warna="kuning" :href="route('admin.verifikasi.index')" />
        <x-kartu-statistik label="Menunggu Pimpinan" :nilai="$statistik['menunggu']" ikon="shield-check" warna="biru" :href="route('admin.permohonan.index', ['status' => 'diverifikasi'])" />
        <x-kartu-statistik label="Surat Diterbitkan" :nilai="$statistik['terbit']" ikon="file-check" warna="hijau" :href="route('admin.surat.index')" />
    </div>

    @if ($siapTerbit->isNotEmpty())
        <x-peringatan tipe="sukses" judul="{{ $siapTerbit->count() }} permohonan disetujui dan siap diterbitkan suratnya" class="mt-6">
            <ul class="mt-1 space-y-1">
                @foreach ($siapTerbit as $p)
                    <li class="flex flex-wrap items-center justify-between gap-2">
                        <span class="min-w-0"><strong>{{ $p->dosen->nama_lengkap }}</strong> — <span class="line-clamp-1 inline">{{ $p->judul_kegiatan }}</span></span>
                        <a href="{{ route('admin.surat.terbitkan', $p) }}" class="tautan inline-flex min-h-9 items-center gap-1 text-sm">Terbitkan Surat <x-ikon nama="arrow-right" class="size-4" /></a>
                    </li>
                @endforeach
            </ul>
        </x-peringatan>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <x-kartu judul="Grafik Aktivitas Bulanan" sub="Permohonan diajukan dan surat terbit, 12 bulan terakhir" ikon="chart">
            <div class="h-72">
                <canvas data-grafik="{{ json_encode(['jenis' => 'line', 'label' => $grafik['label'], 'data' => [
                    ['label' => 'Diajukan', 'nilai' => $grafik['diajukan'], 'warna' => '#123F8A'],
                    ['label' => 'Surat terbit', 'nilai' => $grafik['terbit'], 'warna' => '#C9A227'],
                ]]) }}" role="img" aria-label="Grafik garis jumlah permohonan diajukan dan surat terbit per bulan"></canvas>
            </div>
        </x-kartu>

        <x-kartu judul="Antrean Verifikasi Terlama" ikon="clock" padat>
            <x-slot:aksi>
                <x-tombol :href="route('admin.verifikasi.index')" varian="teks" ukuran="sm" ikon-kanan="arrow-right">Semua</x-tombol>
            </x-slot:aksi>
            @forelse ($antrean as $p)
                <div class="flex items-center gap-3 border-b border-netral-200 px-5 py-3.5 last:border-0 sm:px-6">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold">{{ $p->dosen->nama_lengkap }}</p>
                        <p class="truncate text-sm text-netral-600">{{ $p->judul_kegiatan }}</p>
                        <p class="text-xs text-netral-600">Diajukan {{ $p->diajukan_at?->locale('id')->diffForHumans() }}</p>
                    </div>
                    <x-tombol :href="route('admin.verifikasi.show', $p)" varian="sekunder" ukuran="sm">Periksa</x-tombol>
                </div>
            @empty
                <x-kosong judul="Antrean kosong" pesan="Semua permohonan sudah diperiksa. Kerja bagus!" ikon="check-circle" />
            @endforelse
        </x-kartu>
    </div>
</x-layouts.app>
