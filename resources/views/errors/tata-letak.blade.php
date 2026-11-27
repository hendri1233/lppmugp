<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kode }} · {{ $judul }} · LPPM UGP</title>
    @php $adaVite = is_file(public_path('build/manifest.json')) || is_file(public_path('hot')); @endphp
    @if ($adaVite)
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="min-h-screen bg-ugp-50 font-sans text-netral-900 antialiased" style="font-family: system-ui, sans-serif; background:#F5F8FD;">
    <main class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg rounded-2xl border border-netral-200 bg-white p-8 text-center shadow-sm">
            <img src="{{ asset('img/logo-ugp-placeholder.svg') }}" onerror="this.style.display='none'" alt="" class="mx-auto size-14 opacity-90" style="width:56px;height:56px;">
            <p class="mt-5 text-6xl font-bold tracking-tight text-ugp-700" style="font-size:56px;color:#123F8A;margin:16px 0 0;">{{ $kode }}</p>
            <h1 class="mt-2 text-2xl font-bold text-ugp-900" style="color:#0B2A5B;">{{ $judul }}</h1>
            <p class="mt-2 text-netral-600" style="color:#4B5563;">{{ $pesan }}</p>
            <div class="mt-7 flex flex-col justify-center gap-2 sm:flex-row">
                @auth
                    <a href="{{ route('dasbor') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-ugp-700 px-5 font-semibold text-white hover:bg-ugp-900" style="background:#123F8A;color:#fff;padding:12px 20px;border-radius:8px;text-decoration:none;">Kembali ke Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-ugp-700 px-5 font-semibold text-white hover:bg-ugp-900" style="background:#123F8A;color:#fff;padding:12px 20px;border-radius:8px;text-decoration:none;">Ke Halaman Masuk</a>
                @endauth
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('beranda') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-ugp-200 px-5 font-semibold text-ugp-700 hover:bg-ugp-50">Halaman Sebelumnya</a>
            </div>
        </div>
    </main>
</body>
</html>
