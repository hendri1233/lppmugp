@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'wajib' => false,
    'bantuan' => null,
    'id' => null,
    'ikon' => null,
])
@php
    $id = $id ?? 'f-'.str_replace(['[', ']', '.'], '-', $name);
    $kunciGalat = str_replace(['[', ']'], ['.', ''], $name);
    $galat = $errors->first($kunciGalat);
    $nilai = $type === 'password' ? null : old($kunciGalat, $value);
    $desc = trim(($bantuan ? $id.'-bantuan ' : '').($galat ? $id.'-galat' : ''));
@endphp
<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if ($label)
        <label for="{{ $id }}" class="label-input">
            {{ $label }} @if ($wajib)<span class="text-bahaya" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <div class="relative">
        @if ($ikon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-netral-400">
                <x-ikon :nama="$ikon" class="size-5" />
            </span>
        @endif
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
            @if (! is_null($nilai)) value="{{ $nilai }}" @endif
            @if ($wajib) required aria-required="true" @endif
            @if ($galat) aria-invalid="true" @endif
            @if ($desc) aria-describedby="{{ $desc }}" @endif
            {{ $attributes->except('class')->merge(['class' => 'kolom-input'.($galat ? ' galat' : '').($ikon ? ' pl-10' : '')]) }}>
    </div>
    @if ($bantuan)
        <p id="{{ $id }}-bantuan" class="mt-1.5 text-sm text-netral-600">{{ $bantuan }}</p>
    @endif
    @if ($galat)
        <p id="{{ $id }}-galat" class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-bahaya-tua" role="alert">
            <x-ikon nama="alert-triangle" class="mt-0.5 size-4" /> {{ $galat }}
        </p>
    @endif
</div>
