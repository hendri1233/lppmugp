<x-layouts.app judul="Profil" :breadcrumb="['Profil' => null]">
    <x-judul-halaman judul="Profil Saya" sub="Perbarui data diri dan kata sandi akun Anda." />

    <div class="grid gap-6 lg:grid-cols-[1fr_2fr]">
        <x-kartu>
            <div class="flex flex-col items-center text-center">
                <span class="flex size-20 items-center justify-center rounded-full bg-ugp-700 text-2xl font-bold text-white">{{ $user->inisial() }}</span>
                <p class="mt-3 text-lg font-bold text-ugp-900">{{ $user->nama_lengkap }}</p>
                <p class="text-netral-600">{{ $user->labelRole() }}</p>
            </div>
            <dl class="mt-5 divide-y divide-netral-200 border-t border-netral-200">
                <x-rincian label="Username">{{ $user->username }}</x-rincian>
                @if ($user->nidn)<x-rincian label="NIDN">{{ $user->nidn }}</x-rincian>@endif
                <x-rincian label="Terdaftar sejak">{{ tgl_indo($user->created_at) }}</x-rincian>
            </dl>
            <p class="mt-3 text-sm text-netral-600">Username dan NIDN hanya dapat diubah oleh Admin LPPM.</p>
        </x-kartu>

        <div class="space-y-6">
            <x-kartu judul="Data Diri" ikon="user">
                <form method="POST" action="{{ route('profil.update') }}" class="space-y-5">
                    @csrf @method('PUT')
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-input name="nama_lengkap" label="Nama Lengkap (beserta gelar)" :value="$user->nama_lengkap" wajib class="sm:col-span-2" maxlength="100" />
                        <x-input name="email" type="email" label="Email" :value="$user->email" wajib inputmode="email" autocomplete="email" />
                        <x-input name="no_hp" type="tel" label="No. HP" :value="$user->no_hp" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" />
                        <div>
                            <label for="f-program_studi" class="label-input">Program Studi</label>
                            <input id="f-program_studi" name="program_studi" list="daftar-prodi" value="{{ old('program_studi', $user->program_studi) }}" class="kolom-input" maxlength="100">
                            <datalist id="daftar-prodi">@foreach ($daftarProdi as $nm)<option value="{{ $nm }}">@endforeach</datalist>
                        </div>
                        <x-input name="jabatan_fungsional" label="Jabatan Fungsional" :value="$user->jabatan_fungsional" list="daftar-jabfung" maxlength="50" />
                        <datalist id="daftar-jabfung"><option value="Tenaga Pengajar"><option value="Asisten Ahli"><option value="Lektor"><option value="Lektor Kepala"><option value="Guru Besar"></datalist>
                    </div>
                    <div class="flex justify-end"><x-tombol ikon="save">Simpan Profil</x-tombol></div>
                </form>
            </x-kartu>

            <x-kartu judul="Ubah Kata Sandi" ikon="lock" sub="Minimal 8 karakter, kombinasi huruf dan angka.">
                <form method="POST" action="{{ route('profil.kata-sandi') }}" class="space-y-5">
                    @csrf @method('PUT')
                    <x-input name="sandi_lama" type="password" label="Kata Sandi Saat Ini" wajib autocomplete="current-password" />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-input name="password" type="password" label="Kata Sandi Baru" wajib autocomplete="new-password" />
                        <x-input name="password_confirmation" type="password" label="Ulangi Kata Sandi Baru" wajib autocomplete="new-password" />
                    </div>
                    <div class="flex justify-end"><x-tombol ikon="key">Ubah Kata Sandi</x-tombol></div>
                </form>
            </x-kartu>
        </div>
    </div>
</x-layouts.app>
