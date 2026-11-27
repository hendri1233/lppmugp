@props([
    'name',
    'label' => null,
    'opsi' => [],          // ['nilai' => 'Label'] atau daftar nilai
    'value' => null,
    'kosong' => null,      // teks opsi kosong, contoh: "Semua status"
    'wajib' => false,
    'bantuan' => null,
    'id' => null,
])
@php
    $id = $id ?? 'f-'.$name;
    $galat = $errors->first($name);
    $nilai = (string) old($name, $value);
    $daftar = array_is_list($opsi) ? array_combine($opsi, $opsi) : $opsi;
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="label-input">
            {{ $label }} @if ($wajib)<span class="text-bahaya" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <div class="relative">
        <select id="{{ $id }}" name="{{ $name }}"
            @if ($wajib) required aria-required="true" @endif
            @if ($galat) aria-invalid="true" aria-describedby="{{ $id }}-galat" @endif
            {{ $attributes->except('class')->merge(['class' => 'kolom-input appearance-none pr-10'.($galat ? ' galat' : '')]) }}>
            @if (! is_null($kosong))
                <option value="">{{ $kosong }}</option>
            @endif
            @foreach ($daftar as $k => $v)
                <option value="{{ $k }}" @selected($nilai === (string) $k)>{{ $v }}</option>
            @endforeach
        </select>
        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-netral-600">
            <x-ikon nama="chevron-down" class="size-4" />
        </span>
    </div>
    @if ($bantuan)
        <p class="mt-1.5 text-sm text-netral-600">{{ $bantuan }}</p>
    @endif
    @if ($galat)
        <p id="{{ $id }}-galat" class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-bahaya-tua" role="alert">
            <x-ikon nama="alert-triangle" class="mt-0.5 size-4" /> {{ $galat }}
        </p>
    @endif
</div>
