{{-- Tabel responsif: tampil di layar md ke atas; di HP gunakan daftar kartu (slot "seluler"). --}}
@props(['label' => 'Tabel data'])
@isset($seluler)
    <div class="divide-y divide-netral-200 md:hidden">{{ $seluler }}</div>
@endisset
<div @class(['overflow-x-auto', 'hidden md:block' => isset($seluler)])>
    <table {{ $attributes->merge(['class' => 'w-full min-w-[640px] text-left text-[15px]']) }} aria-label="{{ $label }}">
        <thead class="border-b border-netral-200 bg-ugp-50 text-[13px] font-semibold uppercase tracking-wide text-netral-600">
            {{ $kepala }}
        </thead>
        <tbody class="divide-y divide-netral-200 [&>tr:hover]:bg-ugp-50/60">
            {{ $slot }}
        </tbody>
    </table>
</div>
