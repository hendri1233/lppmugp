@props(['label', 'nilai', 'ikon' => 'file-text', 'warna' => 'biru', 'href' => null, 'ket' => null])
@php
    $gaya = [
        'biru' => 'bg-ugp-100 text-ugp-700',
        'kuning' => 'bg-status-diajukan-bg text-status-diajukan-fg',
        'oranye' => 'bg-status-revisi-bg text-status-revisi-fg',
        'hijau' => 'bg-status-disetujui-bg text-status-disetujui-fg',
        'merah' => 'bg-status-ditolak-bg text-status-ditolak-fg',
        'emas' => 'bg-emas-100 text-emas-600',
    ][$warna] ?? 'bg-ugp-100 text-ugp-700';
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'group flex items-start gap-4 rounded-xl border border-netral-200 bg-white p-4 shadow-sm transition sm:p-5'.($href ? ' hover:border-ugp-200 hover:shadow-md' : '')]) }}>
    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $gaya }}">
        <x-ikon :nama="$ikon" class="size-6" />
    </span>
    <div class="min-w-0">
        <p class="text-sm font-medium leading-snug text-netral-600">{{ $label }}</p>
        <p class="mt-0.5 text-2xl font-bold tabular-nums text-ugp-900 sm:text-3xl">{{ $nilai }}</p>
        @if ($ket)<p class="mt-0.5 text-xs text-netral-600">{{ $ket }}</p>@endif
    </div>
</{{ $tag }}>
