<x-layouts.app judul="Dasbor Pimpinan">
    <x-judul-halaman judul="Dasbor Pimpinan" :sub="'Selamat datang, '.auth()->user()->nama_lengkap.'.'">
        <x-slot:aksi>
            <x-tombol :href="route('pimpinan.persetujuan.index')" ukuran="lg" ikon="clipboard-check">Menunggu Persetujuan ({{ $statistik['menunggu'] }})</x-tombol>
        </x-slot:aksi>
    </x-judul-halaman>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-kartu-statistik label="Menunggu Persetujuan" :nilai="$statistik['menunggu']" ikon="clock" warna="kuning" :href="route('pimpinan.persetujuan.index')" />
        <x-kartu-statistik label="Disetujui Bulan Ini" :nilai="$statistik['disetujui_bulan_ini']" ikon="check-circle" warna="hijau" />
        <x-kartu-statistik label="Ditolak" :nilai="$statistik['ditolak']" ikon="x-circle" warna="merah" />
        <x-kartu-statistik label="Total Surat Terbit" :nilai="$statistik['terbit']" ikon="file-check" warna="biru" :href="route('pimpinan.arsip')" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        <x-kartu judul="Aktivitas Bulanan" sub="Permohonan diajukan dan surat terbit, 12 bulan terakhir" ikon="chart">
            <div class="h-72">
                <canvas data-grafik="{{ json_encode(['jenis' => 'bar', 'label' => $grafik['label'], 'data' => [
                    ['label' => 'Diajukan', 'nilai' => $grafik['diajukan'], 'warna' => '#123F8A'],
                    ['label' => 'Surat terbit', 'nilai' => $grafik['terbit'], 'warna' => '#C9A227'],
                ]]) }}" role="img" aria-label="Grafik batang jumlah permohonan dan surat terbit per bulan"></canvas>
            </div>
        </x-kartu>
        <x-kartu judul="Komposisi Status" ikon="chart">
            <div class="h-72">
                <canvas data-grafik="{{ json_encode(['jenis' => 'doughnut', 'label' => array_keys($perStatus), 'data' => [
                    ['label' => 'Permohonan', 'nilai' => array_values($perStatus), 'warna' => ['#9CA3AF', '#D97706', '#EA580C', '#2563EB', '#16A34A', '#DC2626']],
                ]]) }}" role="img" aria-label="Grafik donat jumlah permohonan per status"></canvas>
            </div>
        </x-kartu>
    </div>

    <x-kartu judul="Menunggu Persetujuan Anda" ikon="clipboard-check" class="mt-6" padat>
        <x-slot:aksi><x-tombol :href="route('pimpinan.persetujuan.index')" varian="teks" ukuran="sm" ikon-kanan="arrow-right">Semua</x-tombol></x-slot:aksi>
        @forelse ($menunggu as $p)
            <div class="flex flex-col gap-3 border-b border-netral-200 px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:px-6">
                <div class="min-w-0 flex-1">
                    <p class="font-semibold leading-snug">{{ $p->judul_kegiatan }}</p>
                    <p class="text-sm text-netral-600">{{ $p->dosen->nama_lengkap }} · {{ $p->jenis_kegiatan }} · Diverifikasi {{ $p->diverifikasi_at?->locale('id')->diffForHumans() }}</p>
                </div>
                <x-tombol :href="route('pimpinan.persetujuan.show', $p)" ukuran="sm" ikon="eye">Tinjau</x-tombol>
            </div>
        @empty
            <x-kosong judul="Tidak ada yang menunggu" pesan="Semua permohonan sudah Anda putuskan." ikon="check-circle" />
        @endforelse
    </x-kartu>
</x-layouts.app>
