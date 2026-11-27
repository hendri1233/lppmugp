@props(['tipe' => 'info', 'judul' => null])
@php
    $gaya = [
        'sukses' => ['border-green-200 bg-status-disetujui-bg text-status-disetujui-fg', 'check-circle'],
        'galat' => ['border-red-200 bg-status-ditolak-bg text-status-ditolak-fg', 'x-circle'],
        'peringatan' => ['border-orange-200 bg-status-revisi-bg text-status-revisi-fg', 'alert-triangle'],
        'info' => ['border-ugp-200 bg-ugp-100 text-ugp-900', 'info'],
    ][$tipe];
@endphp
<div {{ $attributes->merge(['class' => 'flex gap-3 rounded-xl border px-4 py-3.5 '.$gaya[0]]) }} role="{{ $tipe === 'galat' ? 'alert' : 'status' }}">
    <x-ikon :nama="$gaya[1]" class="mt-0.5 size-5" />
    <div class="min-w-0 flex-1 text-[15px] leading-relaxed">
        @if ($judul)<p class="font-bold">{{ $judul }}</p>@endif
        <div>{{ $slot }}</div>
        @isset($aksi)<div class="mt-3 flex flex-wrap gap-2">{{ $aksi }}</div>@endisset
    </div>
</div>
