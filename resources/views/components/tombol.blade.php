@props([
    'varian' => 'utama',   // utama | sekunder | bahaya | bahaya-garis | sukses | peringatan-garis | teks
    'ukuran' => 'md',      // sm | md | lg
    'href' => null,
    'type' => 'submit',
    'ikon' => null,
    'ikonKanan' => null,
    'penuh' => false,
])
@php
    $dasar = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition duration-150 select-none focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-ugp-500 disabled:cursor-not-allowed disabled:opacity-55 aria-disabled:cursor-not-allowed aria-disabled:opacity-55';
    $ukuranKelas = [
        'sm' => 'min-h-9 px-3 py-1.5 text-sm',
        'md' => 'min-h-11 px-4 py-2.5 text-[15px]',
        'lg' => 'min-h-12 px-6 py-3 text-base',
    ][$ukuran];
    $varianKelas = [
        'utama' => 'bg-ugp-700 text-white shadow-sm hover:bg-ugp-900 active:bg-ugp-900',
        'sekunder' => 'border border-ugp-200 bg-white text-ugp-700 hover:border-ugp-500 hover:bg-ugp-50 active:bg-ugp-100',
        'bahaya' => 'bg-bahaya text-white shadow-sm hover:bg-bahaya-tua',
        'bahaya-garis' => 'border border-red-300 bg-white text-bahaya-tua hover:bg-red-50 hover:border-bahaya',
        'sukses' => 'bg-sukses-tua text-white shadow-sm hover:bg-green-800',
        'peringatan-garis' => 'border border-orange-300 bg-white text-orange-800 hover:bg-orange-50 hover:border-orange-500',
        'teks' => 'text-ugp-700 hover:bg-ugp-100 hover:text-ugp-900',
    ][$varian];
    $kelas = trim("$dasar $ukuranKelas $varianKelas ".($penuh ? 'w-full' : ''));
    $ukuranIkon = $ukuran === 'sm' ? 'size-4' : 'size-5';
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>
        @if ($ikon)<x-ikon :nama="$ikon" :class="$ukuranIkon" />@endif
        <span>{{ $slot }}</span>
        @if ($ikonKanan)<x-ikon :nama="$ikonKanan" :class="$ukuranIkon" />@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $kelas]) }}>
        @if ($ikon)<x-ikon :nama="$ikon" :class="$ukuranIkon" data-ikon-biasa />@endif
        @if ($type === 'submit')
            <x-ikon nama="loader" :class="$ukuranIkon.' hidden animate-spin'" data-ikon-memuat />
        @endif
        <span>{{ $slot }}</span>
        @if ($ikonKanan)<x-ikon :nama="$ikonKanan" :class="$ukuranIkon" />@endif
    </button>
@endif
