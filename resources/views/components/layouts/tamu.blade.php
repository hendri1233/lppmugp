{{-- Layout halaman tamu: login, lupa/atur ulang kata sandi --}}
@props(['judul' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B2A5B">
    <title>{{ $judul ? $judul.' · ' : '' }}LPPM UGP Takengon</title>
    <link rel="icon" href="{{ logo_url() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ugp-50 font-sans text-netral-900 antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        {{-- Panel kiri (desktop) --}}
        <aside class="relative hidden overflow-hidden bg-ugp-900 text-white lg:flex lg:flex-col lg:justify-between lg:p-12 xl:p-16">
            <div class="pointer-events-none absolute inset-0 opacity-[0.07]" aria-hidden="true"
                style="background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0); background-size: 22px 22px;"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full border-[40px] border-white/5" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 size-[28rem] rounded-full border-[56px] border-emas-500/10" aria-hidden="true"></div>

            <a href="{{ route('beranda') }}" class="relative flex items-center gap-3">
                <img src="{{ logo_url() }}" alt="Logo Universitas Gajah Putih" class="size-12 rounded-full bg-white p-0.5">
                <span class="leading-tight">
                    <span class="block text-lg font-bold">LPPM UGP</span>
                    <span class="block text-sm text-white/70">Universitas Gajah Putih Takengon</span>
                </span>
            </a>

            <div class="relative max-w-lg">
                <p class="text-sm font-semibold uppercase tracking-widest text-emas-500">Layanan Daring LPPM</p>
                <h2 class="mt-3 text-4xl font-bold leading-tight xl:text-[44px]">Surat tugas penelitian dan PkM, tanpa antre di loket.</h2>
                <ul class="mt-8 space-y-4 text-white/85">
                    <li class="flex gap-3"><x-ikon nama="send" class="mt-0.5 text-emas-500" /> Ajukan permohonan dari mana saja, kurang dari 3 menit.</li>
                    <li class="flex gap-3"><x-ikon nama="clock" class="mt-0.5 text-emas-500" /> Pantau status pengajuan kapan saja secara transparan.</li>
                    <li class="flex gap-3"><x-ikon nama="qr" class="mt-0.5 text-emas-500" /> Surat bernomor otomatis dengan QR verifikasi keaslian.</li>
                </ul>
            </div>

            <p class="relative text-sm text-white/60">© {{ date('Y') }} LPPM Universitas Gajah Putih Takengon</p>
        </aside>

        <main class="relative flex flex-col items-center justify-center px-4 py-10 sm:px-6">
            <div class="pointer-events-none absolute inset-0 opacity-60 lg:hidden" aria-hidden="true"
                style="background-image: radial-gradient(circle at 1px 1px, #C7D7F4 1px, transparent 0); background-size: 20px 20px;"></div>
            <div class="relative w-full max-w-[420px]">
                {{ $slot }}
            </div>
            <p class="relative mt-8 text-center text-sm text-netral-600 lg:hidden">© {{ date('Y') }} LPPM Universitas Gajah Putih Takengon</p>
        </main>
    </div>
    @include('components.layouts.toast')
</body>
</html>
