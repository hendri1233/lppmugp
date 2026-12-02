@php $baru = ! $u->exists; @endphp
<x-layouts.app :judul="$baru ? 'Tambah Pengguna' : 'Ubah Pengguna'" :breadcrumb="['Data Pengguna' => route('admin.pengguna.index'), ($baru ? 'Tambah' : 'Ubah') => null]">
    <x-judul-halaman :judul="$baru ? 'Tambah Pengguna' : 'Ubah Pengguna'" :sub="$baru ? 'Buat akun baru untuk dosen, admin, atau pimpinan.' : $u->nama_lengkap" />

    <form method="POST" action="{{ $baru ? route('admin.pengguna.store') : route('admin.pengguna.update', $u) }}" class="max-w-3xl space-y-6"
        x-data="{ role: @js(old('role', $u->role)) }">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <x-kartu judul="Data Akun" ikon="user">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="nama_lengkap" label="Nama Lengkap (beserta gelar)" :value="$u->nama_lengkap" wajib class="sm:col-span-2" maxlength="100" />
                <div>
                    <label for="f-role" class="label-input">Peran <span class="text-bahaya" aria-hidden="true">*</span></label>
                    <select id="f-role" name="role" x-model="role" class="kolom-input" required>
                        @foreach (\App\Models\User::LABEL_ROLE as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                    </select>
                    @error('role')<p class="mt-1.5 text-sm font-medium text-bahaya-tua">{{ $message }}</p>@enderror
                </div>
                <div x-show="role !== 'dosen'">
                    <x-input name="username" label="Username" :value="$u->username" wajib maxlength="50" autocapitalize="none" x-bind:disabled="role === 'dosen'" />
                </div>
                <div x-show="role === 'dosen'">
                    <x-input name="nidn" label="NIDN" :value="$u->nidn" inputmode="numeric" maxlength="20" bantuan="Wajib untuk dosen. NIDN akan otomatis digunakan sebagai username." />
                </div>
                <x-input name="email" type="email" label="Email (opsional)" :value="$u->email" inputmode="email" maxlength="120" />
                <x-input name="no_hp" type="tel" label="No. HP" :value="$u->no_hp" inputmode="tel" maxlength="20" />
                <div>
                    <label for="f-program_studi" class="label-input">Program Studi</label>
                    <input id="f-program_studi" name="program_studi" list="daftar-prodi" value="{{ old('program_studi', $u->program_studi) }}" class="kolom-input" maxlength="100">
                    <datalist id="daftar-prodi">@foreach ($daftarProdi as $nm)<option value="{{ $nm }}">@endforeach</datalist>
                </div>
                <x-input name="jabatan_fungsional" label="Jabatan Fungsional" :value="$u->jabatan_fungsional" list="daftar-jabfung" maxlength="50" />
                <datalist id="daftar-jabfung"><option value="Tenaga Pengajar"><option value="Asisten Ahli"><option value="Lektor"><option value="Lektor Kepala"><option value="Guru Besar"></datalist>
                <label class="flex min-h-11 cursor-pointer items-center gap-3 sm:col-span-2">
                    <input type="hidden" name="aktif" value="0">
                    <input type="checkbox" name="aktif" value="1" class="size-5 accent-ugp-700" @checked(old('aktif', $u->aktif ?? true))> Akun aktif (dapat masuk ke sistem)
                </label>
            </div>
        </x-kartu>

        <x-kartu judul="Kata Sandi" ikon="lock" :sub="$baru ? 'Minimal 8 karakter, kombinasi huruf dan angka.' : 'Kosongkan jika tidak ingin mengubah kata sandi.'">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="password" type="password" label="Kata Sandi" :wajib="$baru" autocomplete="new-password" />
                <x-input name="password_confirmation" type="password" label="Ulangi Kata Sandi" :wajib="$baru" autocomplete="new-password" />
            </div>
        </x-kartu>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-tombol :href="route('admin.pengguna.index')" varian="sekunder" ukuran="lg">Batal</x-tombol>
            <x-tombol ukuran="lg" ikon="save">{{ $baru ? 'Simpan Pengguna' : 'Simpan Perubahan' }}</x-tombol>
        </div>
    </form>
</x-layouts.app>
