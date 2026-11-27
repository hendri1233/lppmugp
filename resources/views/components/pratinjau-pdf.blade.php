{{-- Pratinjau PDF tersemat; di HP tampil tombol "Buka PDF" karena penyematan sering tidak didukung. --}}
@props(['src', 'judul' => 'Pratinjau berkas PDF', 'tinggi' => 'h-[70vh]', 'nama' => null])
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-netral-200 bg-netral-100']) }}>
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-netral-200 bg-white px-4 py-2.5">
        <p class="flex min-w-0 items-center gap-2 text-sm font-semibold text-netral-900">
            <x-ikon nama="file-text" class="size-4 text-bahaya-tua" />
            <span class="truncate">{{ $nama ?? $judul }}</span>
        </p>
        <a href="{{ $src }}" target="_blank" rel="noopener" class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-2.5 text-sm font-semibold text-ugp-700 hover:bg-ugp-100">
            <x-ikon nama="maximize" class="size-4" /> Buka di tab baru
        </a>
    </div>
    <iframe src="{{ $src }}#view=FitH" title="{{ $judul }}" class="hidden w-full bg-white md:block {{ $tinggi }}" loading="lazy"></iframe>
    <div class="flex flex-col items-center gap-3 px-4 py-8 text-center md:hidden">
        <span class="flex size-14 items-center justify-center rounded-full bg-white text-bahaya-tua shadow-sm"><x-ikon nama="file-text" class="size-7" /></span>
        <p class="text-sm text-netral-600">Pratinjau PDF lebih nyaman dibuka di layar penuh.</p>
        <x-tombol :href="$src" target="_blank" rel="noopener" ikon="external-link" varian="sekunder">Buka PDF</x-tombol>
    </div>
</div>
