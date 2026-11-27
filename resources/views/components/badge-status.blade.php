@props(['status', 'terbit' => false])
@php
    $s = $status instanceof \App\Enums\StatusPermohonan ? $status : \App\Enums\StatusPermohonan::from($status);
@endphp
@if ($terbit && $s === \App\Enums\StatusPermohonan::Disetujui)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-status-disetujui-bg px-2.5 py-1 text-[13px] font-semibold text-status-disetujui-fg ring-1 ring-inset ring-green-600/20']) }}>
        <x-ikon nama="file-check" class="size-3.5" /> Surat Terbit
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[13px] font-semibold ring-1 ring-inset ring-black/5 '.$s->kelasBadge()]) }}>
        <x-ikon :nama="$s->ikon()" class="size-3.5" /> {{ $s->label() }}
    </span>
@endif
