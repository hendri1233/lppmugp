<x-layouts.app judul="Data Pengguna" :breadcrumb="['Data Pengguna' => null]">
    <x-judul-halaman judul="Data Pengguna" sub="Kelola akun dosen, admin, dan pimpinan.">
        <x-slot:aksi>
            <x-tombol type="button" varian="sekunder" ikon="upload" @click="$dispatch('buka-modal', 'impor')">Impor Dosen</x-tombol>
            <x-tombol :href="route('admin.pengguna.create')" ikon="plus">Tambah Pengguna</x-tombol>
        </x-slot:aksi>
    </x-judul-halaman>

    <x-kartu padat>
        <form method="GET" class="flex flex-col gap-3 border-b border-netral-200 p-4 sm:flex-row sm:items-end sm:p-5" data-tanpa-memuat>
            <div class="flex-1">
                <label for="q" class="label-input">Cari</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" /></span>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama, username, NIDN, email" class="kolom-input pl-10">
                </div>
            </div>
            <x-pilihan name="role" label="Peran" :opsi="\App\Models\User::LABEL_ROLE" :value="request('role')" kosong="Semua peran" class="sm:w-44" />
            <x-pilihan name="aktif" label="Status Akun" :opsi="['1' => 'Aktif', '0' => 'Nonaktif']" :value="request('aktif')" kosong="Semua" class="sm:w-36" />
            <div class="flex gap-2">
                <x-tombol ikon="filter" class="flex-1">Terapkan</x-tombol>
                @if (request()->hasAny(['q', 'role', 'aktif']))
                    <x-tombol :href="route('admin.pengguna.index')" varian="sekunder" ikon="rotate-ccw">Atur Ulang</x-tombol>
                @endif
            </div>
        </form>

        @if ($pengguna->isEmpty())
            <x-kosong judul="Pengguna tidak ditemukan" ikon="users" />
        @else
            <x-tabel label="Daftar pengguna">
                <x-slot:kepala>
                    <tr>
                        <th scope="col" class="px-5 py-3">Nama</th>
                        <th scope="col" class="px-3 py-3">Username / NIDN</th>
                        <th scope="col" class="px-3 py-3">Peran</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </x-slot:kepala>
                <x-slot:seluler>
                    @foreach ($pengguna as $u)
                        <article class="p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold">{{ $u->nama_lengkap }}</p>
                                    <p class="text-sm text-netral-600">{{ $u->username }} · {{ $u->labelRole() }}</p>
                                </div>
                                @include('admin.pengguna._status', ['u' => $u])
                            </div>
                            <div class="mt-3">@include('admin.pengguna._aksi', ['u' => $u])</div>
                        </article>
                    @endforeach
                </x-slot:seluler>
                @foreach ($pengguna as $u)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-ugp-100 text-sm font-bold text-ugp-700">{{ $u->inisial() }}</span>
                                <span class="min-w-0"><span class="block font-semibold">{{ $u->nama_lengkap }}</span><span class="block truncate text-sm text-netral-600">{{ $u->email }}</span></span>
                            </div>
                        </td>
                        <td class="px-3 py-3.5"><span class="block">{{ $u->username }}</span>@if ($u->program_studi)<span class="text-sm text-netral-600">{{ $u->program_studi }}</span>@endif</td>
                        <td class="px-3 py-3.5">{{ $u->labelRole() }}@if ($u->isDosen())<span class="block text-xs text-netral-600">{{ $u->permohonan_count }} permohonan</span>@endif</td>
                        <td class="px-3 py-3.5">@include('admin.pengguna._status', ['u' => $u])</td>
                        <td class="px-5 py-3.5 text-right">@include('admin.pengguna._aksi', ['u' => $u])</td>
                    </tr>
                @endforeach
            </x-tabel>
            <div class="border-t border-netral-200 p-4">{{ $pengguna->links() }}</div>
        @endif
    </x-kartu>

    {{-- Modal impor --}}
    <div x-data="{ buka: {{ $errors->has('berkas') ? 'true' : 'false' }} }" @buka-modal.window="if ($event.detail === 'impor') buka = true" @keydown.escape.window="buka = false">
        <template x-teleport="body">
            <div x-show="buka" x-cloak class="fixed inset-0 z-[70] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="judul-impor">
                <div class="absolute inset-0 bg-ugp-900/55" @click="buka = false"></div>
                <form x-trap.noscroll="buka" method="POST" action="{{ route('admin.pengguna.impor') }}" enctype="multipart/form-data" class="relative w-full max-w-lg rounded-t-2xl bg-white p-6 shadow-xl sm:rounded-2xl">
                    @csrf
                    <h2 id="judul-impor" class="text-lg font-bold text-ugp-900">Impor Akun Dosen dari Excel</h2>
                    <ol class="mt-3 list-decimal space-y-1 pl-5 text-[15px] text-netral-600">
                        <li>Unduh <a href="{{ route('admin.pengguna.templat') }}" class="tautan">templat Excel</a>.</li>
                        <li>Isi kolom <strong>nama_lengkap, nidn, email</strong> (wajib), lalu kolom lain jika ada.</li>
                        <li>Username otomatis = NIDN. Kata sandi kosong = <code class="rounded bg-netral-100 px-1">Dosen#2026</code>.</li>
                    </ol>
                    <div class="mt-4">
                        <label for="f-berkas" class="label-input">Berkas XLSX/CSV <span class="text-bahaya" aria-hidden="true">*</span></label>
                        <input id="f-berkas" type="file" name="berkas" required accept=".xlsx,.xls,.csv" class="kolom-input file:mr-3 file:rounded-md file:border-0 file:bg-ugp-100 file:px-3 file:py-1.5 file:font-semibold file:text-ugp-700">
                        @error('berkas')<p class="mt-1.5 text-sm font-medium text-bahaya-tua" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-tombol type="button" varian="sekunder" @click="buka = false">Batal</x-tombol>
                        <x-tombol ikon="upload">Impor Sekarang</x-tombol>
                    </div>
                </form>
            </div>
        </template>
    </div>
</x-layouts.app>
