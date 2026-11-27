@props(['judul' => null, 'breadcrumb' => []])
@php
    $user = auth()->user();
    $menu = match ($user->role) {
        'dosen' => [
            ['Dasbor', 'dosen.dasbor', 'dasbor', 'dosen.dasbor'],
            ['Ajukan Surat Tugas', 'dosen.permohonan.create', 'file-plus', 'dosen.permohonan.create'],
            ['Riwayat Pengajuan', 'dosen.permohonan.index', 'history', ['dosen.permohonan.index', 'dosen.permohonan.show', 'dosen.permohonan.edit']],
            ['Profil', 'profil', 'user', ['profil', 'dosen.profil']],
        ],
        'admin' => [
            ['Dasbor', 'admin.dasbor', 'dasbor', 'admin.dasbor'],
            ['Antrean Verifikasi', 'admin.verifikasi.index', 'clipboard-check', 'admin.verifikasi.*'],
            ['Semua Permohonan', 'admin.permohonan.index', 'list', 'admin.permohonan.*'],
            ['Surat Tugas Terbit', 'admin.surat.index', 'file-check', 'admin.surat.*'],
            ['Laporan', 'admin.laporan', 'chart', 'admin.laporan*'],
            ['Data Pengguna', 'admin.pengguna.index', 'users', 'admin.pengguna.*'],
            ['Data Master', 'admin.master.index', 'database', 'admin.master.*'],
            ['Pengaturan', 'admin.pengaturan', 'settings', 'admin.pengaturan*'],
        ],
        'pimpinan' => [
            ['Dasbor', 'pimpinan.dasbor', 'dasbor', 'pimpinan.dasbor'],
            ['Menunggu Persetujuan', 'pimpinan.persetujuan.index', 'clipboard-check', 'pimpinan.persetujuan.*'],
            ['Laporan', 'pimpinan.laporan', 'chart', 'pimpinan.laporan*'],
            ['Arsip Surat', 'pimpinan.arsip', 'archive', ['pimpinan.arsip', 'pimpinan.permohonan.show']],
        ],
    };
    $menuTambahan = $user->isAdmin()
        ? [['Hasil Uji SUS', 'admin.sus.index', 'smile', 'admin.sus.*'], ['Log Aktivitas', 'admin.log', 'activity', 'admin.log']]
        : [];
    $ruteCari = match ($user->role) {
        'dosen' => route('dosen.permohonan.index'),
        'admin' => route('admin.permohonan.index'),
        'pimpinan' => route('pimpinan.arsip'),
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B2A5B">
    <title>{{ $judul ? $judul.' · ' : '' }}LPPM UGP</title>
    <link rel="icon" href="{{ logo_url() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ugp-50 font-sans text-netral-900 antialiased" x-data="{ drawer: false }" @keydown.escape="drawer = false">
    <a href="#konten" class="sr-only z-[100] rounded-lg bg-white px-4 py-2 font-semibold text-ugp-700 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Lewati ke konten utama</a>

    {{-- Sidebar desktop --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-ugp-900 text-white lg:flex" aria-label="Menu utama">
        @include('components.layouts.sidebar-isi')
    </aside>

    {{-- Drawer HP/tablet --}}
    <div x-show="drawer" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div x-show="drawer" x-transition.opacity.duration.150ms class="absolute inset-0 bg-ugp-900/60" @click="drawer = false"></div>
        <aside x-show="drawer" x-trap.noscroll="drawer"
            x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
            class="relative flex h-full w-72 max-w-[85vw] flex-col bg-ugp-900 text-white shadow-2xl">
            <button type="button" @click="drawer = false" class="absolute right-2 top-3 inline-flex size-11 items-center justify-center rounded-lg text-white/80 hover:bg-white/10" aria-label="Tutup menu">
                <x-ikon nama="x" />
            </button>
            @include('components.layouts.sidebar-isi')
        </aside>
    </div>

    <div class="flex min-h-screen min-w-0 flex-col lg:pl-64">
        {{-- Header --}}
        <header class="sticky top-0 z-30 border-b border-netral-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center gap-2 px-3 sm:gap-3 sm:px-6 lg:px-8">
                <button type="button" @click="drawer = true" class="inline-flex size-11 items-center justify-center rounded-lg text-ugp-900 hover:bg-ugp-100 lg:hidden" aria-label="Buka menu">
                    <x-ikon nama="menu" class="size-6" />
                </button>
                <a href="{{ route('dasbor') }}" class="flex items-center gap-2 lg:hidden">
                    <img src="{{ logo_url() }}" alt="Logo Universitas Gajah Putih" class="size-8 rounded-full bg-white">
                    <span class="font-bold text-ugp-900">LPPM UGP</span>
                </a>
                <x-breadcrumb :item="$breadcrumb" class="hidden min-w-0 lg:block" />

                <div class="ml-auto flex items-center gap-1 sm:gap-2">
                    <form action="{{ $ruteCari }}" method="GET" role="search" class="relative hidden md:block" data-tanpa-memuat>
                        <label for="cari-global" class="sr-only">Cari permohonan</label>
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-netral-400"><x-ikon nama="search" class="size-4" /></span>
                        <input id="cari-global" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, kode, dosen…"
                            class="h-10 w-56 rounded-lg border border-netral-200 bg-ugp-50 pl-9 pr-3 text-sm focus:border-ugp-500 focus:bg-white focus:outline-none focus:ring-3 focus:ring-ugp-500/25 xl:w-72">
                    </form>

                    <x-notifikasi-lonceng :jumlah="$notifBelumDibaca ?? 0" :daftar="$notifTerbaru ?? collect()" />

                    <div class="relative" x-data="{ buka: false }" @click.outside="buka = false" @keydown.escape="buka = false">
                        <button type="button" @click="buka = !buka" :aria-expanded="buka" aria-haspopup="menu"
                            class="flex min-h-11 items-center gap-2 rounded-lg px-1.5 hover:bg-ugp-100 sm:px-2" aria-label="Menu akun {{ $user->nama_lengkap }}">
                            <span class="flex size-9 items-center justify-center rounded-full bg-ugp-700 text-sm font-bold text-white">{{ $user->inisial() }}</span>
                            <span class="hidden text-left leading-tight xl:block">
                                <span class="block max-w-40 truncate text-sm font-semibold">{{ $user->nama_lengkap }}</span>
                                <span class="block text-xs text-netral-600">{{ $user->labelRole() }}</span>
                            </span>
                            <x-ikon nama="chevron-down" class="hidden size-4 text-netral-600 sm:block" />
                        </button>
                        <div x-show="buka" x-cloak x-transition.origin.top.right role="menu"
                            class="absolute right-0 top-full z-50 mt-1 w-64 overflow-hidden rounded-xl border border-netral-200 bg-white py-1 shadow-xl">
                            <div class="border-b border-netral-200 px-4 py-3">
                                <p class="truncate font-semibold">{{ $user->nama_lengkap }}</p>
                                <p class="text-sm text-netral-600">{{ $user->labelRole() }}{{ $user->nidn ? ' · NIDN '.$user->nidn : '' }}</p>
                            </div>
                            <a href="{{ route('profil') }}" role="menuitem" class="flex min-h-11 items-center gap-3 px-4 text-[15px] hover:bg-ugp-50"><x-ikon nama="user" class="size-4" /> Profil Saya</a>
                            <a href="{{ route('notifikasi.index') }}" role="menuitem" class="flex min-h-11 items-center gap-3 px-4 text-[15px] hover:bg-ugp-50"><x-ikon nama="bell" class="size-4" /> Notifikasi</a>
                            <a href="{{ route('sus.form') }}" role="menuitem" class="flex min-h-11 items-center gap-3 px-4 text-[15px] hover:bg-ugp-50"><x-ikon nama="smile" class="size-4" /> Isi Kuesioner Kepuasan</a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-netral-200">
                                @csrf
                                <button role="menuitem" class="flex min-h-11 w-full items-center gap-3 px-4 text-[15px] text-bahaya-tua hover:bg-red-50"><x-ikon nama="log-out" class="size-4" /> Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="konten" tabindex="-1" @class(['flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8', 'pb-28 lg:pb-8' => $user->isDosen()])>
            <div class="mx-auto max-w-7xl">
                @if (count($breadcrumb))
                    <x-breadcrumb :item="$breadcrumb" class="mb-4 lg:hidden" />
                @endif

                @if (session('info'))
                    <x-peringatan tipe="info" class="mb-5">{{ session('info') }}</x-peringatan>
                @endif
                @if (session('daftarGalatImpor'))
                    <x-peringatan tipe="peringatan" judul="Sebagian baris tidak dapat diimpor" class="mb-5">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach (session('daftarGalatImpor') as $g)<li>{{ $g }}</li>@endforeach
                        </ul>
                    </x-peringatan>
                @endif

                {{ $slot }}
            </div>
        </main>

        <footer class="hidden border-t border-netral-200 bg-white px-8 py-4 text-center text-sm text-netral-600 lg:block">
            © {{ date('Y') }} LPPM Universitas Gajah Putih Takengon
        </footer>
    </div>

    {{-- Navigasi bawah khusus Dosen (HP/tablet) --}}
    @if ($user->isDosen())
        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-netral-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigasi cepat">
            <ul class="grid grid-cols-4">
                @foreach ($menu as [$label, $rute, $ikon, $pola])
                    @php $aktif = request()->routeIs(...(array) $pola); @endphp
                    <li>
                        <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                            class="flex min-h-16 flex-col items-center justify-center gap-1 px-1 text-xs font-semibold {{ $aktif ? 'text-ugp-700' : 'text-netral-600' }}">
                            <span class="{{ $aktif ? 'bg-ugp-100' : '' }} flex h-8 w-14 items-center justify-center rounded-full">
                                <x-ikon :nama="$ikon" class="size-5" />
                            </span>
                            {{ ['Dasbor' => 'Dasbor', 'Ajukan Surat Tugas' => 'Ajukan', 'Riwayat Pengajuan' => 'Riwayat', 'Profil' => 'Profil'][$label] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif

    @include('components.layouts.toast')
</body>
</html>
