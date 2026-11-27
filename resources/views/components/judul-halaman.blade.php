@props(['judul', 'sub' => null])
<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        <h1 class="judul-garis text-2xl font-bold tracking-tight text-ugp-900 sm:text-[28px] sm:leading-9">{{ $judul }}</h1>
        @if ($sub)<p class="mt-3 text-netral-600">{{ $sub }}</p>@endif
    </div>
    @isset($aksi)
        <div class="flex flex-wrap gap-2 [&>*]:flex-1 sm:[&>*]:flex-none">{{ $aksi }}</div>
    @endisset
</div>
