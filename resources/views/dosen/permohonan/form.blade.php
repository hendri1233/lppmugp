@php
    $baru = ! $p->exists;
    $revisi = ! $baru && $p->status === \App\Enums\StatusPermohonan::Revisi;
    $judulHalaman = $baru ? 'Ajukan Surat Tugas' : ($revisi ? 'Perbaiki Permohonan' : 'Lanjutkan Draf');
    $user = auth()->user();
@endphp
<x-layouts.app :judul="$judulHalaman" :breadcrumb="$baru
    ? ['Ajukan Surat Tugas' => null]
    : ['Riwayat Pengajuan' => route('dosen.permohonan.index'), $p->kode_permohonan => route('dosen.permohonan.show', $p), $judulHalaman => null]">

    <x-judul-halaman :judul="$judulHalaman" sub="Formulir Pengajuan Surat Tugas Penelitian / PkM. Kolom bertanda * wajib diisi." />

    @if ($revisi && $p->catatan_revisi)
        <x-peringatan tipe="peringatan" judul="Catatan revisi dari Admin LPPM" class="mb-6">
            <p class="whitespace-pre-line">{{ $p->catatan_revisi }}</p>
        </x-peringatan>
    @endif
    @if ($disalin)
        <x-peringatan tipe="info" class="mb-6">Data disalin dari permohonan yang ditolak. Periksa kembali, perbaiki sesuai alasan penolakan, lalu unggah proposal terbaru.</x-peringatan>
    @endif

    <form method="POST" enctype="multipart/form-data" data-unggah
        action="{{ $baru ? route('dosen.permohonan.store') : route('dosen.permohonan.update', $p) }}"
        x-data="{
            mulai: @js(old('tgl_mulai', $p->tgl_mulai?->format('Y-m-d'))),
            selesai: @js(old('tgl_selesai', $p->tgl_selesai?->format('Y-m-d'))),
            get galatTanggal() { return this.mulai && this.selesai && this.selesai < this.mulai },
            jenis: @js(old('jenis_kegiatan', $p->jenis_kegiatan ?? 'Penelitian')),
            judul: @js(old('judul_kegiatan', $p->judul_kegiatan ?? '')),
        }"
        @submit="if (galatTanggal) { $event.preventDefault(); $event.stopImmediatePropagation(); $refs.selesai.focus(); }"
        class="space-y-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        {{-- Bagian 1: Identitas --}}
        <x-kartu judul="1. Identitas Dosen" sub="Terisi otomatis dari profil Anda." ikon="user">
            <div class="grid gap-4 rounded-lg bg-netral-100 p-4 sm:grid-cols-3">
                <div><p class="text-sm text-netral-600">Nama Lengkap</p><p class="font-semibold">{{ $user->nama_lengkap }}</p></div>
                <div><p class="text-sm text-netral-600">NIDN</p><p class="font-semibold">{{ $user->nidn ?? '-' }}</p></div>
                <div><p class="text-sm text-netral-600">Program Studi</p><p class="font-semibold">{{ $user->program_studi ?? '-' }}</p></div>
            </div>
            <p class="mt-3 text-sm text-netral-600">Data tidak sesuai? <a href="{{ route('profil') }}" class="tautan">Perbarui profil Anda</a>.</p>
        </x-kartu>

        {{-- Bagian 2: Data Kegiatan --}}
        <x-kartu judul="2. Data Kegiatan" ikon="file-text">
            <div class="space-y-5">
                <fieldset>
                    <legend class="label-input">Jenis Kegiatan <span class="text-bahaya" aria-hidden="true">*</span></legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach (['Penelitian' => ['flask', 'Penelitian', 'Kegiatan riset dan pengumpulan data ilmiah.'], 'Pengabdian' => ['sprout', 'Pengabdian kepada Masyarakat', 'Pelatihan, pendampingan, atau penyuluhan.']] as $nilai => [$ikon, $label, $ket])
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 p-4 transition"
                                :class="jenis === '{{ $nilai }}' ? 'border-ugp-700 bg-ugp-100/60' : 'border-netral-200 bg-white hover:border-ugp-200'">
                                <input type="radio" name="jenis_kegiatan" value="{{ $nilai }}" x-model="jenis" class="mt-1 size-5 accent-ugp-700" required>
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg" :class="jenis === '{{ $nilai }}' ? 'bg-ugp-700 text-white' : 'bg-ugp-100 text-ugp-700'">
                                    <x-ikon :nama="$ikon" />
                                </span>
                                <span><span class="block font-bold text-netral-900">{{ $label }}</span><span class="block text-sm text-netral-600">{{ $ket }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('jenis_kegiatan')<p class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert">{{ $message }}</p>@enderror
                </fieldset>

                <div>
                    <x-area-teks name="judul_kegiatan" label="Judul Kegiatan" :value="$p->judul_kegiatan" wajib baris="3" maxlength="500" minlength="10"
                        x-model="judul" placeholder="Contoh: Rancang Bangun Sistem Informasi Pertanian Kopi Gayo" />
                    <p class="mt-1 text-right text-xs text-netral-600" aria-live="polite"><span x-text="judul.length"></span>/500 karakter</p>
                </div>

                <x-input name="lokasi" label="Lokasi Pelaksanaan" :value="$p->lokasi" wajib maxlength="255" ikon="map-pin"
                    placeholder="Contoh: Desa Kebayakan, Kecamatan Kebayakan, Aceh Tengah" />

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="f-tgl_mulai" class="label-input">Tanggal Mulai <span class="text-bahaya" aria-hidden="true">*</span></label>
                        <input id="f-tgl_mulai" type="date" name="tgl_mulai" x-model="mulai" required
                            class="kolom-input @error('tgl_mulai') galat @enderror" @error('tgl_mulai') aria-invalid="true" @enderror>
                        @error('tgl_mulai')<p class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="f-tgl_selesai" class="label-input">Tanggal Selesai <span class="text-bahaya" aria-hidden="true">*</span></label>
                        <input id="f-tgl_selesai" x-ref="selesai" type="date" name="tgl_selesai" x-model="selesai" :min="mulai" required
                            class="kolom-input @error('tgl_selesai') galat @enderror" :class="galatTanggal && 'galat'"
                            :aria-invalid="galatTanggal || {{ $errors->has('tgl_selesai') ? 'true' : 'false' }}" aria-describedby="galat-tgl-selesai">
                        <p id="galat-tgl-selesai" x-show="galatTanggal" x-cloak class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert">Tanggal selesai tidak boleh sebelum tanggal mulai.</p>
                        @error('tgl_selesai')<p class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert" x-show="!galatTanggal">{{ $message }}</p>@enderror
                    </div>
                </div>

                <x-area-teks name="tujuan" label="Tujuan Singkat (opsional)" :value="$p->tujuan" baris="3" maxlength="2000"
                    bantuan="Jelaskan secara singkat tujuan kegiatan. Boleh dikosongkan." />

                <div class="border-t border-netral-200 pt-5">
                    <x-pilih-anggota :daftar-dosen="$daftarDosen" :anggota-awal="$anggotaAwal" />
                </div>
            </div>
        </x-kartu>

        {{-- Bagian 3: Dokumen --}}
        <x-kartu judul="3. Dokumen" ikon="upload-file">
            {{-- Templat proposal untuk dosen yang belum memiliki format --}}
            <div class="mb-5 flex flex-col gap-4 rounded-xl border border-emas-500/40 bg-emas-100 p-4 sm:flex-row sm:items-center">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-white text-emas-600 shadow-xs">
                    <x-ikon nama="file-text" class="size-6" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="font-bold text-netral-900">Belum punya format proposal?</p>
                    <p class="text-sm text-netral-600">
                        Unduh templat <span class="font-semibold" x-text="jenis === 'Pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian'"></span>,
                        isi sesuai petunjuk, simpan sebagai <strong>PDF</strong>, lalu unggah di bawah ini.
                    </p>
                </div>
                <a :href="jenis === 'Pengabdian' ? @js(route('templat.unduh', 'pengabdian')) : @js(route('templat.unduh', 'penelitian'))"
                    class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg border border-emas-500 bg-white px-4 font-semibold text-ugp-900 hover:bg-emas-100">
                    <x-ikon nama="download" /> Unduh Templat
                </a>
            </div>

            <x-unggah-berkas name="proposal" label="Berkas Proposal (PDF)" :wajib="! $p->file_proposal"
                :berkas-saat-ini="$p->nama_file_asli" :tautan-saat-ini="$p->file_proposal ? route('berkas.proposal', $p) : null" />
        </x-kartu>

        {{-- Tombol aksi (menempel di bawah layar pada HP) --}}
        <div class="sticky bottom-16 z-20 -mx-4 border-t border-netral-200 bg-white/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6 lg:static lg:mx-0 lg:rounded-xl lg:border lg:px-6 lg:py-4 lg:shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row-reverse sm:items-center">
                <x-tombol name="aksi" value="kirim" ukuran="lg" ikon="send" class="w-full sm:w-auto">{{ $revisi ? 'Kirim Ulang Perbaikan' : 'Kirim Permohonan' }}</x-tombol>
                @if ($baru || $p->status === \App\Enums\StatusPermohonan::Draft)
                    <x-tombol name="aksi" value="draf" varian="sekunder" ukuran="lg" ikon="save" class="w-full sm:w-auto">Simpan Draf</x-tombol>
                @else
                    <x-tombol name="aksi" value="draf" varian="sekunder" ukuran="lg" ikon="save" class="w-full sm:w-auto">Simpan Tanpa Mengirim</x-tombol>
                @endif
                <x-tombol :href="$baru ? route('dosen.dasbor') : route('dosen.permohonan.show', $p)" varian="teks" ukuran="lg" class="w-full sm:mr-auto sm:w-auto">Batal</x-tombol>
            </div>
        </div>
    </form>
</x-layouts.app>
