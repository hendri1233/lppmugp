@php use App\Enums\StatusPermohonan as S; @endphp
<x-layouts.app :judul="'Detail '.$p->kode_permohonan" :breadcrumb="['Riwayat Pengajuan' => route('dosen.permohonan.index'), $p->kode_permohonan => null]">

    {{-- Kepala --}}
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
                <x-tombol :href="route('dosen.permohonan.surat', $p)" ukuran="lg" ikon="download">Unduh Surat Tugas</x-tombol>
            @endif
            @can('update', $p)
                <x-tombol :href="route('dosen.permohonan.edit', $p)" ukuran="lg" ikon="pencil">{{ $p->status === S::Revisi ? 'Perbaiki dan Kirim Ulang' : 'Lanjutkan Draf' }}</x-tombol>
            @endcan
            @if ($p->status === S::Ditolak && ! $sebagaiAnggota)
                <x-tombol :href="route('dosen.permohonan.create', ['salin' => $p->id])" ukuran="lg" ikon="copy">Ajukan Ulang</x-tombol>
            @endif
            @can('cancel', $p)
                <x-tombol type="button" varian="bahaya-garis" ukuran="lg" ikon="x-circle" @click="$dispatch('buka-modal', 'batalkan')">Batalkan</x-tombol>
            @endcan
        </div>
    </div>

    @if ($sebagaiAnggota)
        <x-peringatan tipe="info" class="mb-6">Anda tercantum sebagai <strong>anggota tim</strong> pada permohonan ini. Permohonan diajukan dan dikelola oleh {{ $p->dosen->nama_lengkap }} (ketua).</x-peringatan>
    @endif
    {{-- Catatan revisi / penolakan (menonjol) --}}
    @if ($p->status === S::Revisi && $p->catatan_revisi)
        <x-peringatan tipe="peringatan" judul="Permohonan Anda perlu revisi" class="mb-6">
            <p class="whitespace-pre-line">{{ $p->catatan_revisi }}</p>
            <x-slot:aksi>
                @can('update', $p)<x-tombol :href="route('dosen.permohonan.edit', $p)" ukuran="sm" ikon="pencil">Perbaiki Sekarang</x-tombol>@endcan
            </x-slot:aksi>
        </x-peringatan>
    @elseif ($p->status === S::Ditolak)
        <x-peringatan tipe="galat" judul="Permohonan ditolak" class="mb-6">
            <p class="whitespace-pre-line">{{ $p->alasan_penolakan }}</p>
            <x-slot:aksi>
                @unless ($sebagaiAnggota)<x-tombol :href="route('dosen.permohonan.create', ['salin' => $p->id])" ukuran="sm" varian="sekunder" ikon="copy">Ajukan Ulang dengan Data Ini</x-tombol>@endunless
            </x-slot:aksi>
        </x-peringatan>
    @elseif ($p->status === S::Disetujui && ! $p->suratTugas)
        <x-peringatan tipe="info" class="mb-6">Permohonan telah disetujui Pimpinan. Surat tugas sedang diterbitkan oleh Admin LPPM. Anda akan menerima notifikasi saat surat siap diunduh.</x-peringatan>
    @elseif ($p->suratTugas)
        <x-peringatan tipe="sukses" judul="Surat tugas telah terbit" class="mb-6">
            Nomor surat <strong>{{ $p->suratTugas->nomor_surat }}</strong>, terbit {{ tgl_indo($p->suratTugas->tanggal_terbit) }}.
        </x-peringatan>
    @elseif ($p->status === S::Draft)
        <x-peringatan tipe="info" class="mb-6">Permohonan ini masih berupa draf dan belum dikirim ke LPPM.</x-peringatan>
    @endif

    @if ($p->status !== S::Draft)
        <x-kartu class="mb-6">
            <x-linimasa-status :p="$p" />
        </x-kartu>
    @endif

    <div class="grid gap-6 xl:grid-cols-[1fr_1.1fr]">
        <div class="space-y-6">
            <x-kartu judul="Rincian Permohonan" ikon="file-text">
                <x-rincian-permohonan :p="$p" :tampil-dosen="$sebagaiAnggota" />
            </x-kartu>
            <x-kartu judul="Riwayat Status" ikon="history">
                <x-tabel-riwayat :p="$p" />
            </x-kartu>
        </div>
        <div class="space-y-6">
            @if ($p->file_proposal)
                <x-pratinjau-pdf :src="route('berkas.proposal', $p)" :nama="$p->nama_file_asli" />
            @else
                <x-kartu><x-kosong judul="Belum ada proposal" pesan="Unggah berkas proposal PDF sebelum mengirim permohonan." ikon="upload-file" /></x-kartu>
            @endif
            <x-riwayat-berkas :p="$p" />
        </div>
    </div>

    @can('cancel', $p)
        <x-modal-konfirmasi id="batalkan" judul="Batalkan permohonan ini?" pesan="Permohonan yang dibatalkan tidak dapat dikembalikan. Anda dapat membuat pengajuan baru kapan saja."
            :aksi="route('dosen.permohonan.destroy', $p)" metode="DELETE" tombol="Ya, Batalkan" varian="bahaya" warna-ikon="merah" ikon="x-circle" />
    @endcan
</x-layouts.app>
