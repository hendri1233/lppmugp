@props(['label', 'ikon' => null])
{{-- Label di samping nilai bila wadah cukup lebar (container query), bertumpuk bila sempit --}}
<div {{ $attributes->merge(['class' => 'py-3 @lg:grid @lg:grid-cols-[170px_1fr] @lg:gap-4']) }}>
    <dt class="flex items-center gap-1.5 text-sm font-medium text-netral-600">
        @if ($ikon)<x-ikon :nama="$ikon" class="size-4" />@endif {{ $label }}
    </dt>
    <dd class="mt-0.5 break-words text-netral-900 @lg:mt-0">{{ $slot }}</dd>
</div>
