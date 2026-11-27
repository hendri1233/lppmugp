@props(['judul' => null, 'sub' => null, 'ikon' => null, 'padat' => false])
<section {{ $attributes->merge(['class' => 'rounded-xl border border-netral-200 bg-white shadow-sm']) }}>
    @if ($judul || isset($aksi))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-netral-200 px-5 py-4 sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                @if ($ikon)
                    <span class="flex size-9 items-center justify-center rounded-lg bg-ugp-100 text-ugp-700"><x-ikon :nama="$ikon" /></span>
                @endif
                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-ugp-900">{{ $judul }}</h2>
                    @if ($sub)<p class="text-sm text-netral-600">{{ $sub }}</p>@endif
                </div>
            </div>
            @isset($aksi)<div class="flex flex-wrap items-center gap-2">{{ $aksi }}</div>@endisset
        </header>
    @endif
    <div @class(['@container', 'px-5 py-5 sm:px-6' => ! $padat])>
        {{ $slot }}
    </div>
</section>
