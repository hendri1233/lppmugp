<x-layouts.publik>
    {{-- Pahlawan --}}
    <section class="relative overflow-hidden bg-ugp-900 text-white">
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]" aria-hidden="true"
            style="background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0); background-size: 22px 22px;"></div>
        <div class="pointer-events-none absolute -right-28 -top-28 size-[26rem] rounded-full border-[48px] border-emas-500/10" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-[1.3fr_1fr] lg:items-center lg:px-8">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-sm font-semibold text-emas-500">
                    <x-ikon nama="graduation" class="size-4" /> Layanan Daring LPPM UGP
                </p>
                <h1 class="mt-5 text-3xl font-bold leading-tight sm:text-5xl sm:leading-[1.15]">
                    Sistem Permohonan Surat Tugas<br class="hidden sm:block"> Penelitian dan PkM
                </h1>
                <p class="mt-5 max-w-xl text-lg text-white/80">
                    Ajukan surat tugas secara daring, pantau statusnya kapan saja, dan unduh surat resmi bernomor otomatis dengan QR verifikasi — tanpa perlu membawa berkas ke loket.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-white px-6 font-semibold text-ugp-900 shadow-sm hover:bg-ugp-100">
                        Masuk ke Sistem <x-ikon nama="arrow-right" />
                    </a>
                    <a href="#alur" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg border border-white/30 px-6 font-semibold text-white hover:bg-white/10">
                        Lihat Alur Pengajuan
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="rotate-1 rounded-2xl bg-white p-6 text-netral-900 shadow-2xl">
                    <div class="flex items-center gap-3 border-b border-netral-200 pb-4">
                        <img src="{{ logo_url() }}" alt="" class="size-12 rounded-full">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-netral-600">Surat Tugas</p>
                            <p class="font-bold text-ugp-900">014/LPPM-UGP/ST/XI/2026</p>
                        </div>
                    </div>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-netral-600">Kegiatan</dt><dd class="font-semibold">Penelitian</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-netral-600">Lokasi</dt><dd class="font-semibold">Takengon, Aceh Tengah</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-netral-600">Status</dt><dd><x-badge-status status="disetujui" terbit /></dd></div>
                    </dl>
                    <div class="mt-5 flex items-center gap-3 rounded-xl bg-ugp-50 p-3">
                        <span class="flex size-12 items-center justify-center rounded-lg bg-white text-ugp-900 shadow-sm"><x-ikon nama="qr" class="size-7" /></span>
                        <p class="text-sm text-netral-600">Pindai QR pada surat untuk memeriksa keasliannya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur 4 langkah --}}
    <section id="alur" class="mx-auto max-w-7xl scroll-mt-4 px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="judul-garis text-2xl font-bold text-ugp-900 sm:text-3xl">Alur Pengajuan dalam 4 Langkah</h2>
            <p class="mt-4 text-netral-600">Proses sederhana dan transparan dari pengajuan hingga surat tugas siap diunduh.</p>
        </div>
        @php
            $langkah = [
                ['file-plus', 'Ajukan', 'Dosen mengisi formulir singkat dan mengunggah proposal PDF.'],
                ['clipboard-check', 'Verifikasi', 'Admin LPPM memeriksa kelengkapan berkas atau meminta revisi.'],
                ['shield-check', 'Persetujuan', 'Ketua LPPM menyetujui permohonan secara elektronik.'],
                ['download', 'Unduh Surat', 'Surat tugas PDF bernomor dan ber-QR siap diunduh.'],
            ];
        @endphp
        <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($langkah as $i => [$ikon, $judul, $ket])
                <li class="relative rounded-xl border border-netral-200 bg-white p-6 shadow-sm">
                    <span class="absolute right-5 top-5 text-4xl font-bold text-ugp-100">{{ $i + 1 }}</span>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-ugp-700 text-white"><x-ikon :nama="$ikon" class="size-6" /></span>
                    <h3 class="mt-5 text-lg font-bold text-ugp-900">{{ $judul }}</h3>
                    <p class="mt-1 text-netral-600">{{ $ket }}</p>
                </li>
            @endforeach
        </ol>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 rounded-2xl border border-emas-500/40 bg-emas-100 p-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-lg font-bold text-ugp-900">Ingin memeriksa keaslian surat tugas?</p>
                <p class="text-netral-600">Pindai QR code pada surat menggunakan kamera ponsel. Halaman verifikasi akan terbuka otomatis.</p>
            </div>
            <x-tombol :href="route('login')" ikon-kanan="arrow-right">Masuk ke Sistem</x-tombol>
        </div>
    </section>
</x-layouts.publik>
