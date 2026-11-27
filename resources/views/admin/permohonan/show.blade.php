@php
    use App\Enums\StatusPermohonan as S;
    $admin = auth()->user()->isAdmin();
    $bc = $admin
        ? ['Semua Permohonan' => route('admin.permohonan.index'), $p->kode_permohonan => null]
        : ['Arsip Surat' => route('pimpinan.arsip'), $p->kode_permohonan => null];
@endphp
<x-layouts.app :judul="'Detail '.$p->kode_permohonan" :breadcrumb="$bc">
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-semibold text-netral-600">{{ $p->kode_permohonan }}</span>
                <x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" />
            </div>
            <h1 class="mt-2 text-xl font-bold leading-snug text-ugp-900 sm:text-2xl">{{ $p->judul_kegiatan }}</h1>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row lg:shrink-0">
            @if ($p->suratTugas)
                <x-tombol :href="route('berkas.surat', $p)" ikon="download">Unduh Surat Tugas</x-tombol>
            @elseif ($admin && $p->status === S::Disetujui)
                <x-tombol :href="route('admin.surat.terbitkan', $p)" ikon="file-check">Terbitkan Surat</x-tombol>
            @endif
            @if ($admin && $p->status === S::Diajukan)
                <x-tombol :href="route('admin.verifikasi.show', $p)" ikon="clipboard-check">Periksa Permohonan</x-tombol>
            @endif
            @if (! $admin && $p->status === S::Diverifikasi)
                <x-tombol :href="route('pimpinan.persetujuan.show', $p)" ikon="shield-check">Beri Keputusan</x-tombol>
            @endif
        </div>
    </div>

    @if ($p->status === S::Revisi && $p->catatan_revisi)
        <x-peringatan tipe="peringatan" judul="Menunggu perbaikan dosen" class="mb-6"><p class="whitespace-pre-line">{{ $p->catatan_revisi }}</p></x-peringatan>
    @elseif ($p->status === S::Ditolak)
        <x-peringatan tipe="galat" judul="Alasan penolakan" class="mb-6"><p class="whitespace-pre-line">{{ $p->alasan_penolakan }}</p></x-peringatan>
    @endif

    @if ($p->status !== S::Draft)
        <x-kartu class="mb-6"><x-linimasa-status :p="$p" /></x-kartu>
    @endif

    <div class="grid gap-6 xl:grid-cols-[1fr_1.1fr]">
        <div class="space-y-6">
            <x-kartu judul="Rincian Permohonan" ikon="file-text">
                <x-rincian-permohonan :p="$p" />
                <dl class="divide-y divide-netral-200 border-t border-netral-200">
                    <x-rincian label="Verifikator">{{ $p->verifikator?->nama_lengkap ?? '—' }}{{ $p->diverifikasi_at ? ' · '.tgl_indo($p->diverifikasi_at, true) : '' }}</x-rincian>
                    <x-rincian label="Penyetuju">{{ $p->penyetuju?->nama_lengkap ?? '—' }}{{ $p->diputuskan_at ? ' · '.tgl_indo($p->diputuskan_at, true) : '' }}</x-rincian>
                </dl>
            </x-kartu>
            <x-kartu judul="Riwayat Status" ikon="history"><x-tabel-riwayat :p="$p" /></x-kartu>
        </div>
        <div class="space-y-6">
            @if ($p->file_proposal)
                <x-pratinjau-pdf :src="route('berkas.proposal', $p)" :nama="$p->nama_file_asli" />
            @endif
            <x-riwayat-berkas :p="$p" />
        </div>
    </div>
</x-layouts.app>
