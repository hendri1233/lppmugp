@props(['name', 'label' => null, 'value' => null, 'wajib' => false, 'bantuan' => null, 'baris' => 4, 'id' => null])
@php
    $id = $id ?? 'f-'.$name;
    $galat = $errors->first($name);
    $desc = trim(($bantuan ? $id.'-bantuan ' : '').($galat ? $id.'-galat' : ''));
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="label-input">
            {{ $label }} @if ($wajib)<span class="text-bahaya" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $baris }}"
        @if ($wajib) required aria-required="true" @endif
        @if ($galat) aria-invalid="true" @endif
        @if ($desc) aria-describedby="{{ $desc }}" @endif
        {{ $attributes->except('class')->merge(['class' => 'kolom-input leading-relaxed'.($galat ? ' galat' : '')]) }}>{{ old($name, $value) }}</textarea>
    @if ($bantuan)
        <p id="{{ $id }}-bantuan" class="mt-1.5 text-sm text-netral-600">{{ $bantuan }}</p>
    @endif
    @if ($galat)
        <p id="{{ $id }}-galat" class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-bahaya-tua" role="alert">
            <x-ikon nama="alert-triangle" class="mt-0.5 size-4" /> {{ $galat }}
        </p>
    @endif
</div>
