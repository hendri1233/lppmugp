@props(['judul' => 'Belum ada data', 'pesan' => null, 'ikon' => 'inbox'])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center px-6 py-12 text-center']) }}>
    <span class="flex size-16 items-center justify-center rounded-full bg-ugp-100 text-ugp-700">
        <x-ikon :nama="$ikon" class="size-8" />
    </span>
    <p class="mt-4 text-lg font-bold text-ugp-900">{{ $judul }}</p>
    @if ($pesan)<p class="mt-1 max-w-md text-netral-600">{{ $pesan }}</p>@endif
    @if (trim($slot) !== '')<div class="mt-5 flex flex-wrap justify-center gap-2">{{ $slot }}</div>@endif
</div>
