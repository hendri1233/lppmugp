<x-layouts.app judul="Dasbor">
    <div class="mb-6">
        <p class="text-netral-600">{{ \Illuminate\Support\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}</p>
        <h1 class="judul-garis mt-1 text-2xl font-bold text-ugp-900 sm:text-[28px]">Selamat datang, {{ auth()->user()->nama_lengkap }}</h1>
    </div>

    @if ($statistik['revisi'] > 0)
        <x-peringatan tipe="peringatan" judul="Ada {{ $statistik['revisi'] }} permohonan perlu revisi" class="mb-6">
            Admin LPPM meminta perbaikan pada permohonan Anda. Baca catatannya lalu kirim ulang.
            <x-slot:aksi>
                <x-tombol :href="route('dosen.permohonan.index', ['status' => 'revisi'])" varian="peringatan-garis" ukuran="sm" ikon-kanan="arrow-right">Lihat permohonan</x-tombol>
            </x-slot:aksi>
        </x-peringatan>
    @endif

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-kartu-statistik label="Total Diajukan" :nilai="$statistik['total']" ikon="file-text" warna="biru" :href="route('dosen.permohonan.index')" />
        <x-kartu-statistik label="Sedang Diproses" :nilai="$statistik['diproses']" ikon="clock" warna="kuning" :href="route('dosen.permohonan.index', ['status' => 'diajukan'])" />
        <x-kartu-statistik label="Perlu Revisi" :nilai="$statistik['revisi']" ikon="alert-triangle" warna="oranye" :href="route('dosen.permohonan.index', ['status' => 'revisi'])" />
        <x-kartu-statistik label="Disetujui" :nilai="$statistik['disetujui']" ikon="check-circle" warna="hijau" :href="route('dosen.permohonan.index', ['status' => 'disetujui'])" />
    </div>

    {{-- Banner aksi utama --}}
    <a href="{{ route('dosen.permohonan.create') }}"
        class="group relative mt-6 flex flex-col gap-4 overflow-hidden rounded-2xl bg-ugp-700 p-6 text-white shadow-sm transition hover:bg-ugp-900 sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <span class="pointer-events-none absolute -right-10 -top-10 size-48 rounded-full border-[28px] border-white/10" aria-hidden="true"></span>
        <span class="relative">
            <span class="block text-xl font-bold sm:text-2xl">Butuh surat tugas penelitian atau PkM?</span>
            <span class="mt-1 block text-white/80">Isi formulir singkat dan unggah proposal PDF. Selesai dalam hitungan menit.</span>
        </span>
        <span class="relative inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-white px-6 font-bold text-ugp-900 shadow-sm group-hover:bg-emas-100">
            <x-ikon nama="plus" /> Ajukan Surat Tugas
        </span>
    </a>

    <x-kartu judul="Aktivitas Terbaru" ikon="history" class="mt-6" padat>
        <x-slot:aksi>
            <x-tombol :href="route('dosen.permohonan.index')" varian="teks" ukuran="sm" ikon-kanan="arrow-right">Lihat semua</x-tombol>
        </x-slot:aksi>
        @if ($terbaru->isEmpty())
            <x-kosong judul="Belum ada pengajuan" pesan="Mulai dengan menekan tombol Ajukan Surat Tugas di atas." ikon="file-plus" />
        @else
            <ul class="divide-y divide-netral-200">
                @foreach ($terbaru as $p)
                    <li>
                        <a href="{{ route('dosen.permohonan.show', $p) }}" class="flex flex-col gap-2 px-5 py-4 hover:bg-ugp-50 sm:flex-row sm:items-center sm:gap-4 sm:px-6">
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-2 font-semibold text-netral-900">{{ $p->judul_kegiatan }}</p>
                                <p class="text-sm text-netral-600">{{ $p->kode_permohonan }} · {{ $p->jenis_kegiatan }} · Diperbarui {{ tgl_indo($p->updated_at, true) }}</p>
                            </div>
                            <x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" class="self-start sm:self-center" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-kartu>
</x-layouts.app>
