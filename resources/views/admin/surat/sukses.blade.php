<x-layouts.app judul="Surat Terbit" :breadcrumb="['Surat Tugas Terbit' => route('admin.surat.index'), $s->nomor_surat => null]">
    <div class="mx-auto max-w-2xl">
        <x-kartu>
            <div class="flex flex-col items-center py-4 text-center">
                <span class="flex size-16 items-center justify-center rounded-full bg-status-disetujui-bg text-sukses-tua"><x-ikon nama="check-circle" class="size-9" /></span>
                <h1 class="mt-4 text-2xl font-bold text-ugp-900">Surat tugas berhasil diterbitkan</h1>
                <p class="mt-1 text-netral-600">Dosen telah menerima notifikasi dan dapat mengunduh surat dari riwayat pengajuannya.</p>
            </div>
            <dl class="mt-4 divide-y divide-netral-200 border-t border-netral-200">
                <x-rincian label="Nomor Surat"><strong>{{ $s->nomor_surat }}</strong></x-rincian>
                <x-rincian label="Tanggal Terbit">{{ tgl_indo($s->tanggal_terbit) }}</x-rincian>
                <x-rincian label="Dosen">{{ $p->dosen->nama_lengkap }}</x-rincian>
                <x-rincian label="Kegiatan">{{ $p->judul_kegiatan }}</x-rincian>
                <x-rincian label="Tautan Verifikasi"><a href="{{ $s->urlVerifikasi() }}" target="_blank" rel="noopener" class="tautan break-all">{{ $s->urlVerifikasi() }}</a></x-rincian>
            </dl>
            <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
                <x-tombol :href="route('berkas.surat', $p)" ukuran="lg" ikon="download">Unduh PDF</x-tombol>
                <x-tombol :href="route('berkas.surat', ['permohonan' => $p, 'lihat' => 1])" target="_blank" varian="sekunder" ukuran="lg" ikon="eye">Lihat Surat</x-tombol>
                <x-tombol :href="route('admin.dasbor')" varian="teks" ukuran="lg" ikon="arrow-left">Kembali ke Dasbor</x-tombol>
            </div>
        </x-kartu>
    </div>
</x-layouts.app>
