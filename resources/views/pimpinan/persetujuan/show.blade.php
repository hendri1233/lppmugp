@php use App\Enums\StatusPermohonan as S; $bisaDiputuskan = $p->status === S::Diverifikasi; $catatanAdmin = $p->catatanVerifikasi(); @endphp
<x-layouts.app :judul="'Persetujuan '.$p->kode_permohonan" :breadcrumb="['Menunggu Persetujuan' => route('pimpinan.persetujuan.index'), $p->kode_permohonan => null]">
    <div class="mb-6">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm font-semibold text-netral-600">{{ $p->kode_permohonan }}</span>
            <x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" />
        </div>
        <h1 class="mt-2 text-xl font-bold leading-snug text-ugp-900 sm:text-2xl">{{ $p->judul_kegiatan }}</h1>
    </div>

    @unless ($bisaDiputuskan)
        <x-peringatan tipe="info" class="mb-6">Permohonan ini sudah berstatus <strong>{{ $p->status->label() }}</strong> sehingga tidak memerlukan keputusan Anda.</x-peringatan>
    @endunless

    <div class="grid gap-6 lg:grid-cols-[2fr_3fr]">
        <div class="space-y-6">
            <x-kartu judul="Ringkasan" ikon="file-text">
                <x-rincian-permohonan :p="$p" />
            </x-kartu>

            <x-kartu judul="Catatan Verifikasi Admin" ikon="clipboard-check">
                <p class="text-sm text-netral-600">Diverifikasi oleh {{ $p->verifikator?->nama_lengkap ?? '—' }}{{ $p->diverifikasi_at ? ' pada '.tgl_indo($p->diverifikasi_at, false, true) : '' }}</p>
                <p class="mt-2 whitespace-pre-line rounded-lg bg-netral-100 px-3 py-2.5">{{ $catatanAdmin ?: 'Berkas dinyatakan lengkap. Tidak ada catatan tambahan.' }}</p>
            </x-kartu>

            @if ($bisaDiputuskan)
                <div class="flex flex-col gap-3 lg:sticky lg:top-20">
                    <x-tombol type="button" varian="sukses" ukuran="lg" ikon="check" penuh @click="$dispatch('buka-modal', 'setujui')">Setujui</x-tombol>
                    <x-tombol type="button" varian="bahaya-garis" ukuran="lg" ikon="x" penuh @click="$dispatch('buka-modal', 'tolak')">Tolak</x-tombol>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            @if ($p->file_proposal)
                <x-pratinjau-pdf :src="route('berkas.proposal', $p)" :nama="$p->nama_file_asli" tinggi="h-[80vh]" />
            @endif
            <x-kartu judul="Riwayat Status" ikon="history"><x-tabel-riwayat :p="$p" /></x-kartu>
        </div>
    </div>

    @if ($bisaDiputuskan)
        <x-modal-konfirmasi id="setujui" judul="Setujui permohonan ini?" pesan="Admin LPPM akan menerbitkan surat tugas dan dosen akan menerima notifikasi."
            :aksi="route('pimpinan.persetujuan.setujui', $p)" tombol="Ya, Setujui" varian="sukses" ikon="check-circle" warna-ikon="hijau">
            <x-area-teks name="catatan" label="Catatan (opsional)" baris="2" maxlength="1000" />
        </x-modal-konfirmasi>
        <x-modal-konfirmasi id="tolak" judul="Tolak permohonan ini?" pesan="Dosen akan menerima alasan penolakan."
            :aksi="route('pimpinan.persetujuan.tolak', $p)" tombol="Tolak Permohonan" varian="bahaya" ikon="x-circle" warna-ikon="merah">
            <x-area-teks name="alasan_penolakan" label="Alasan Penolakan" wajib baris="4" minlength="10" maxlength="2000"
                bantuan="Wajib diisi, minimal 10 karakter. Jelaskan alasan agar dosen dapat memperbaiki pengajuan berikutnya." />
        </x-modal-konfirmasi>
    @endif
</x-layouts.app>
