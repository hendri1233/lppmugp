@props(['judul' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B2A5B">
    <meta name="description" content="Sistem Permohonan Surat Tugas Penelitian dan PkM LPPM Universitas Gajah Putih Takengon.">
    <title>{{ $judul ? $judul.' · ' : '' }}LPPM UGP Takengon</title>
    <link rel="icon" href="{{ logo_url() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ugp-50 font-sans text-netral-900 antialiased">
    <header class="border-b border-netral-200 bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ logo_url() }}" alt="Logo Universitas Gajah Putih" class="size-10 shrink-0 rounded-full bg-white">
                <span class="min-w-0 leading-tight">
                    <span class="block font-bold text-ugp-900">LPPM UGP</span>
                    <span class="block truncate text-xs text-netral-600">Universitas Gajah Putih Takengon</span>
                </span>
            </a>
            @auth
                <x-tombol :href="route('dasbor')" ukuran="md" ikon="dasbor">Dasbor</x-tombol>
            @else
                <x-tombol :href="route('login')" ukuran="md" ikon-kanan="arrow-right">Masuk</x-tombol>
            @endauth
        </div>
    </header>
    <main>{{ $slot }}</main>
    <footer class="border-t border-netral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-sm text-netral-600 sm:px-6 lg:px-8">
            <p class="font-semibold text-netral-900">{{ pengaturan('nama_lembaga') }}</p>
            <p>{{ pengaturan('alamat_lembaga') }}</p>
            <p class="mt-2">© {{ date('Y') }} LPPM Universitas Gajah Putih Takengon</p>
        </div>
    </footer>
</body>
</html>
