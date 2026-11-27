@props(['name', 'label' => null, 'value' => null, 'wajib' => false, 'bantuan' => null])
@php
    $nilai = $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value;
@endphp
<x-input type="date" :name="$name" :label="$label" :value="$nilai" :wajib="$wajib" :bantuan="$bantuan" {{ $attributes }} />
