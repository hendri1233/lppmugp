<x-layouts.app judul="Pengaturan" :breadcrumb="['Pengaturan' => null]">
    <x-judul-halaman judul="Pengaturan" sub="Kop surat, penandatangan, penomoran, dan notifikasi." />

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
        @csrf @method('PUT')

        <x-kartu judul="Identitas Lembaga & Kop Surat" ikon="graduation">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="nama_universitas" label="Nama Universitas" :value="$atur['nama_universitas']" wajib />
                <x-input name="nama_lembaga" label="Nama Lembaga" :value="$atur['nama_lembaga']" wajib />
                <x-area-teks name="alamat_lembaga" label="Alamat" :value="$atur['alamat_lembaga']" wajib baris="2" class="sm:col-span-2" />
                <x-input name="kontak_lembaga" label="Kontak (telepon, email, laman)" :value="$atur['kontak_lembaga']" class="sm:col-span-2" />
                <div class="sm:col-span-2" x-data="{ pratinjau: null }">
                    <span class="label-input">Logo Kop Surat</span>
                    <div class="flex flex-wrap items-center gap-4">
                        <img :src="pratinjau || @js(logo_url())" alt="Logo saat ini" class="size-20 rounded-full border border-netral-200 bg-white object-contain p-1">
                        <div class="min-w-0 flex-1">
                            <input id="f-logo" type="file" name="logo" accept="image/png,image/jpeg"
                                @change="const f = $event.target.files[0]; pratinjau = f ? URL.createObjectURL(f) : null"
                                class="kolom-input file:mr-3 file:rounded-md file:border-0 file:bg-ugp-100 file:px-3 file:py-1.5 file:font-semibold file:text-ugp-700" aria-describedby="bantuan-logo">
                            <p id="bantuan-logo" class="mt-1.5 text-sm text-netral-600">PNG/JPG maksimal 1 MB, latar transparan disarankan. Tanpa unggahan, sistem memakai <code>public/img/logo-ugp.png</code> (jika ada) atau logo sementara.</p>
                            @error('logo')<p class="mt-1.5 text-sm font-medium text-bahaya-tua">{{ $message }}</p>@enderror
                            @if ($atur['logo_path'])
                                <label class="mt-2 flex min-h-11 items-center gap-2 text-sm"><input type="checkbox" name="hapus_logo" value="1" class="size-5 accent-ugp-700"> Hapus logo unggahan</label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </x-kartu>

        <x-kartu judul="Penandatangan Surat" ikon="pencil">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="nama_penandatangan" label="Nama Penandatangan (beserta gelar)" :value="$atur['nama_penandatangan']" wajib />
                <x-input name="nidn_penandatangan" label="NIDN/NIP Penandatangan" :value="$atur['nidn_penandatangan']" />
                <x-input name="jabatan_penandatangan" label="Jabatan" :value="$atur['jabatan_penandatangan']" wajib class="sm:col-span-2" />
            </div>
        </x-kartu>

        <x-kartu judul="Penomoran & Isi Surat" ikon="file-text">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="prefiks_nomor" label="Prefiks Nomor Surat" :value="$atur['prefiks_nomor']" wajib
                    bantuan="Contoh hasil: 014/{{ $atur['prefiks_nomor'] }}/XI/2026. Nomor urut direset setiap tahun." />
                <x-input name="kota_terbit" label="Kota Terbit" :value="$atur['kota_terbit']" wajib />
                <x-area-teks name="paragraf_pembuka" label="Paragraf Pembuka" :value="$atur['paragraf_pembuka']" wajib baris="3" class="sm:col-span-2" />
                <x-area-teks name="paragraf_penutup" label="Paragraf Penutup" :value="$atur['paragraf_penutup']" wajib baris="3" class="sm:col-span-2" />
            </div>
        </x-kartu>

        <x-kartu judul="Templat Proposal" ikon="file-text" sub="Templat yang dapat diunduh dosen di formulir pengajuan. Unggah format resmi LPPM untuk menggantikan templat bawaan.">
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (\App\Services\TemplatProposal::JENIS as $jenis => $label)
                    <div class="rounded-xl border border-netral-200 p-4">
                        <p class="font-bold text-netral-900">{{ $label === 'Pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian' }}</p>
                        <p class="mt-0.5 text-sm text-netral-600">
                            Saat ini: {{ $templatBawaan[$jenis] ? 'templat bawaan sistem (.docx)' : 'templat unggahan Admin' }}
                        </p>
                        <a href="{{ route('templat.unduh', $jenis) }}" class="tautan mt-2 inline-flex min-h-9 items-center gap-1 text-sm"><x-ikon nama="download" class="size-4" /> Unduh templat saat ini</a>
                        <label for="f-templat_{{ $jenis }}" class="label-input mt-3">Ganti templat (DOCX/DOC/PDF, maks. 5 MB)</label>
                        <input id="f-templat_{{ $jenis }}" type="file" name="templat_{{ $jenis }}" accept=".docx,.doc,.pdf"
                            class="kolom-input file:mr-3 file:rounded-md file:border-0 file:bg-ugp-100 file:px-3 file:py-1.5 file:font-semibold file:text-ugp-700">
                        @error('templat_'.$jenis)<p class="mt-1.5 text-sm font-medium text-bahaya-tua">{{ $message }}</p>@enderror
                        @unless ($templatBawaan[$jenis])
                            <label class="mt-2 flex min-h-11 items-center gap-2 text-sm"><input type="checkbox" name="bawaan_{{ $jenis }}" value="1" class="size-5 accent-ugp-700"> Kembalikan ke templat bawaan</label>
                        @endunless
                    </div>
                @endforeach
            </div>
        </x-kartu>

        <x-kartu judul="Notifikasi Email" ikon="mail">
            <label class="flex cursor-pointer items-start gap-3">
                <input type="checkbox" name="email_notifikasi_aktif" value="1" class="mt-1 size-5 accent-ugp-700" @checked($atur['email_notifikasi_aktif'] === '1')>
                <span><span class="block font-semibold">Kirim email untuk setiap notifikasi</span>
                    <span class="block text-sm text-netral-600">Notifikasi dalam aplikasi (ikon lonceng) tetap berjalan walaupun email dimatikan. Pengaturan SMTP ada di berkas <code>.env</code>.</span></span>
            </label>
        </x-kartu>

        <div class="flex justify-end">
            <x-tombol ukuran="lg" ikon="save">Simpan Pengaturan</x-tombol>
        </div>
    </form>
</x-layouts.app>
