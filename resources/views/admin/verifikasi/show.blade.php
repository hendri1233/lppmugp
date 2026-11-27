@php use App\Enums\StatusPermohonan as S; $bisaDiperiksa = $p->status === S::Diajukan; @endphp
<x-layouts.app :judul="'Verifikasi '.$p->kode_permohonan" :breadcrumb="['Antrean Verifikasi' => route('admin.verifikasi.index'), $p->kode_permohonan => null]">
    <div class="mb-6">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm font-semibold text-netral-600">{{ $p->kode_permohonan }}</span>
            <x-badge-status :status="$p->status" :terbit="(bool) $p->suratTugas" />
        </div>
        <h1 class="mt-2 text-xl font-bold leading-snug text-ugp-900 sm:text-2xl">{{ $p->judul_kegiatan }}</h1>
    </div>

    @unless ($bisaDiperiksa)
        <x-peringatan tipe="info" class="mb-6">
            Permohonan ini berstatus <strong>{{ $p->status->label() }}</strong> sehingga tidak dapat diverifikasi lagi.
            <x-slot:aksi><x-tombol :href="route('admin.permohonan.show', $p)" varian="sekunder" ukuran="sm">Lihat detail lengkap</x-tombol></x-slot:aksi>
        </x-peringatan>
    @endunless

    <div class="grid gap-6 lg:grid-cols-[3fr_2fr]">
        {{-- Kiri: pratinjau PDF --}}
        <div class="order-2 space-y-6 lg:order-1">
            @if ($p->file_proposal)
                <x-pratinjau-pdf :src="route('berkas.proposal', $p)" :nama="$p->nama_file_asli" tinggi="h-[80vh]" />
            @else
                <x-kartu><x-kosong judul="Proposal tidak tersedia" ikon="file" /></x-kartu>
            @endif
            <x-riwayat-berkas :p="$p" />
            <x-kartu judul="Riwayat Status" ikon="history"><x-tabel-riwayat :p="$p" /></x-kartu>
        </div>

        {{-- Kanan: rincian + aksi --}}
        <div class="order-1 space-y-6 lg:order-2">
            <x-kartu judul="Rincian Permohonan" ikon="file-text">
                <x-rincian-permohonan :p="$p" />
            </x-kartu>

            @if ($bisaDiperiksa)
                <x-kartu judul="Hasil Pemeriksaan" ikon="clipboard-check" class="lg:sticky lg:top-20"
                    x-data="{ cek: [false, false, false, false], get semua() { return this.cek.every(Boolean) } }">
                    <fieldset>
                        <legend class="label-input">Daftar periksa (bantuan)</legend>
                        <div class="space-y-1">
                            @foreach (['Identitas dosen sesuai', 'Judul dan lokasi jelas', 'Tanggal pelaksanaan wajar', 'Proposal lengkap dan terbaca'] as $i => $item)
                                <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-lg px-2 hover:bg-ugp-50">
                                    <input type="checkbox" x-model="cek[{{ $i }}]" class="size-5 accent-ugp-700"> <span>{{ $item }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-2 text-sm" :class="semua ? 'text-status-disetujui-fg font-semibold' : 'text-netral-600'"
                            x-text="semua ? 'Semua butir terpenuhi. Permohonan siap diteruskan.' : 'Centang setiap butir yang sudah sesuai.'"></p>
                    </fieldset>

                    <div class="mt-5 space-y-4 border-t border-netral-200 pt-5">
                        <form method="POST" action="{{ route('admin.verifikasi.revisi', $p) }}" class="space-y-3">
                            @csrf
                            <x-area-teks name="catatan_revisi" label="Catatan Revisi" baris="4" maxlength="2000"
                                bantuan="Wajib diisi jika meminta revisi (minimal 10 karakter). Jelaskan apa yang harus diperbaiki dosen."
                                placeholder="Contoh: Lampirkan halaman pengesahan proposal yang sudah ditandatangani Ketua Prodi." />
                            <x-tombol varian="peringatan-garis" ikon="alert-triangle" penuh>Minta Revisi</x-tombol>
                        </form>

                        <div class="relative py-1 text-center text-sm text-netral-600">
                            <span class="relative z-10 bg-white px-3">atau</span>
                            <span class="absolute inset-x-0 top-1/2 h-px bg-netral-200"></span>
                        </div>

                        <x-tombol type="button" ukuran="lg" ikon="send" penuh @click="$dispatch('buka-modal', 'teruskan')">Verifikasi dan Teruskan</x-tombol>
                    </div>
                </x-kartu>
            @endif
        </div>
    </div>

    @if ($bisaDiperiksa)
        <x-modal-konfirmasi id="teruskan" judul="Verifikasi dan teruskan ke Pimpinan?"
            pesan="Berkas dinyatakan lengkap dan permohonan akan diteruskan kepada Ketua LPPM untuk diputuskan."
            :aksi="route('admin.verifikasi.teruskan', $p)" tombol="Verifikasi dan Teruskan" ikon="shield-check" warna-ikon="biru">
            <x-area-teks name="catatan_verifikasi" label="Catatan untuk Pimpinan (opsional)" baris="3" maxlength="2000"
                placeholder="Contoh: Berkas lengkap, proposal sudah disahkan prodi." />
        </x-modal-konfirmasi>
    @endif
</x-layouts.app>
