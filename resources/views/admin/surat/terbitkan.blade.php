<x-layouts.app judul="Terbitkan Surat Tugas" :breadcrumb="['Semua Permohonan' => route('admin.permohonan.index'), $p->kode_permohonan => route('admin.permohonan.show', $p), 'Terbitkan Surat' => null]">
    <x-judul-halaman judul="Terbitkan Surat Tugas" sub="Periksa nomor dan tanggal terbit, lihat pratinjau, lalu terbitkan." />

    @php
        $pratinjauDasar = route('admin.surat.pratinjau', $p);
    @endphp
    <div class="grid gap-6 lg:grid-cols-[2fr_3fr]"
        x-data="{
            nomor: @js(old('nomor_surat', $usulan)),
            usulan: @js($usulan),
            tanggal: @js(old('tanggal_terbit', now()->toDateString())),
            diubah: {{ old('nomor_diubah') ? 'true' : 'false' }},
            src: '',
            romawi: ['', 'I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'],
            init() { this.segarkan(); },
            ubahTanggal() {
                if (!this.diubah && this.tanggal) {
                    const [th, bl] = this.tanggal.split('-');
                    const bagian = this.usulan.split('/');
                    bagian[bagian.length - 2] = this.romawi[parseInt(bl, 10)];
                    bagian[bagian.length - 1] = th;
                    this.nomor = bagian.join('/');
                }
                this.segarkan();
            },
            segarkan() {
                this.src = @js($pratinjauDasar) + '?nomor=' + encodeURIComponent(this.nomor) + '&tanggal=' + encodeURIComponent(this.tanggal);
            },
            kembalikan() { this.nomor = this.usulan; this.diubah = false; this.ubahTanggal(); },
        }">
        <div class="space-y-6">
            <x-kartu judul="Data Surat" ikon="file-check">
                <form method="POST" action="{{ route('admin.surat.terbitkan.proses', $p) }}" id="form-terbit" class="space-y-5">
                    @csrf
                    <input type="hidden" name="nomor_diubah" :value="diubah ? 1 : 0">
                    <div>
                        <label for="f-nomor_surat" class="label-input">Nomor Surat <span class="text-bahaya" aria-hidden="true">*</span></label>
                        <input id="f-nomor_surat" name="nomor_surat" x-model="nomor" @input="diubah = true" @change="segarkan()" required maxlength="60"
                            class="kolom-input font-semibold tabular-nums @error('nomor_surat') galat @enderror" aria-describedby="bantuan-nomor">
                        <p id="bantuan-nomor" class="mt-1.5 text-sm text-netral-600">
                            <span x-show="!diubah">Terisi otomatis dan dijamin tidak ganda. Format: urut/{{ pengaturan('prefiks_nomor') }}/bulan romawi/tahun.</span>
                            <span x-show="diubah" x-cloak class="text-status-revisi-fg">Nomor diubah manual. Sistem tetap memastikan nomor tidak ganda.
                                <button type="button" class="tautan" @click="kembalikan()">Kembalikan otomatis</button></span>
                        </p>
                        @error('nomor_surat')<p class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="f-tanggal_terbit" class="label-input">Tanggal Terbit <span class="text-bahaya" aria-hidden="true">*</span></label>
                        <input id="f-tanggal_terbit" type="date" name="tanggal_terbit" x-model="tanggal" @change="ubahTanggal()" required
                            class="kolom-input @error('tanggal_terbit') galat @enderror">
                        @error('tanggal_terbit')<p class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <x-tombol type="button" ukuran="lg" ikon="file-check" penuh @click="$dispatch('buka-modal', 'terbitkan')">Terbitkan Surat</x-tombol>
                </form>
            </x-kartu>

            <x-kartu judul="Ringkasan Permohonan" ikon="file-text">
                <x-rincian-permohonan :p="$p" />
            </x-kartu>
        </div>

        <div>
            <div class="overflow-hidden rounded-xl border border-netral-200 bg-netral-100">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-netral-200 bg-white px-4 py-2.5">
                    <p class="flex items-center gap-2 text-sm font-semibold"><x-ikon nama="eye" class="size-4 text-ugp-700" /> Pratinjau Surat (belum sah)</p>
                    <div class="flex gap-1">
                        <button type="button" @click="segarkan()" class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-2.5 text-sm font-semibold text-ugp-700 hover:bg-ugp-100"><x-ikon nama="rotate-ccw" class="size-4" /> Segarkan</button>
                        <a :href="src" target="_blank" rel="noopener" class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-2.5 text-sm font-semibold text-ugp-700 hover:bg-ugp-100"><x-ikon nama="maximize" class="size-4" /> Tab baru</a>
                    </div>
                </div>
                <iframe :src="src" title="Pratinjau surat tugas" class="hidden h-[85vh] w-full bg-white md:block"></iframe>
                <div class="px-4 py-8 text-center md:hidden">
                    <a :href="src" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-ugp-200 bg-white px-4 font-semibold text-ugp-700"><x-ikon nama="external-link" /> Buka Pratinjau PDF</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal konfirmasi: kirim form-terbit --}}
    <div x-data="{ buka: false }" @buka-modal.window="if ($event.detail === 'terbitkan') buka = true" @keydown.escape.window="buka = false">
        <template x-teleport="body">
            <div x-show="buka" x-cloak class="fixed inset-0 z-[70] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="judul-terbit">
                <div class="absolute inset-0 bg-ugp-900/55" @click="buka = false"></div>
                <div x-trap.noscroll="buka" class="relative w-full max-w-lg rounded-t-2xl bg-white p-6 shadow-xl sm:rounded-2xl">
                    <div class="flex gap-4">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-status-disetujui-bg text-status-disetujui-fg"><x-ikon nama="file-check" class="size-6" /></span>
                        <div>
                            <h2 id="judul-terbit" class="text-lg font-bold text-ugp-900">Terbitkan surat tugas sekarang?</h2>
                            <p class="mt-1 text-netral-600">Surat akan diterbitkan secara resmi, bernomor, dan dapat diunduh dosen. Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-tombol type="button" varian="sekunder" @click="buka = false">Batal</x-tombol>
                        <x-tombol form="form-terbit" varian="sukses" ikon="file-check">Ya, Terbitkan Surat</x-tombol>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-layouts.app>
