{{--
    Dialog konfirmasi berisi form. Buka dengan: @click="$dispatch('buka-modal', 'id-modal')"
--}}
@props([
    'id',
    'judul',
    'pesan' => null,
    'aksi',
    'metode' => 'POST',
    'tombol' => 'Ya, Lanjutkan',
    'varian' => 'utama',
    'ikon' => 'alert-triangle',
    'warnaIkon' => 'oranye',
])
@php
    $warna = [
        'oranye' => 'bg-status-revisi-bg text-status-revisi-fg',
        'merah' => 'bg-status-ditolak-bg text-status-ditolak-fg',
        'hijau' => 'bg-status-disetujui-bg text-status-disetujui-fg',
        'biru' => 'bg-ugp-100 text-ugp-700',
    ][$warnaIkon];
@endphp
<div x-data="{ buka: {{ $errors->any() && old('_modal') === $id ? 'true' : 'false' }} }"
    @buka-modal.window="if ($event.detail === '{{ $id }}') buka = true"
    @keydown.escape.window="buka = false">
    <template x-teleport="body">
        <div x-show="buka" x-cloak class="fixed inset-0 z-[70] flex items-end justify-center p-0 sm:items-center sm:p-4"
            role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-judul">
            <div x-show="buka" x-transition.opacity.duration.150ms class="absolute inset-0 bg-ugp-900/55" @click="buka = false"></div>
            <div x-show="buka" x-trap.noscroll="buka"
                x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                class="relative w-full max-w-lg rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <form method="POST" action="{{ $aksi }}" class="p-5 sm:p-6">
                    @csrf
                    @if (strtoupper($metode) !== 'POST') @method($metode) @endif
                    <input type="hidden" name="_modal" value="{{ $id }}">
                    <div class="flex gap-4">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full {{ $warna }}">
                            <x-ikon :nama="$ikon" class="size-6" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <h2 id="{{ $id }}-judul" class="text-lg font-bold text-ugp-900">{{ $judul }}</h2>
                            @if ($pesan)<p class="mt-1 text-netral-600">{{ $pesan }}</p>@endif
                        </div>
                    </div>
                    @if (trim($slot) !== '')
                        <div class="mt-4 space-y-4">{{ $slot }}</div>
                    @endif
                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-tombol type="button" varian="sekunder" @click="buka = false">Batal</x-tombol>
                        <x-tombol :varian="$varian">{{ $tombol }}</x-tombol>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
