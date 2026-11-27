@props(['item' => []])
<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex min-w-0 items-center gap-1 text-sm text-netral-600">
        <li class="shrink-0">
            <a href="{{ route('dasbor') }}" class="inline-flex items-center gap-1 rounded hover:text-ugp-700">
                <x-ikon nama="dasbor" class="size-4" /><span>Dasbor</span>
            </a>
        </li>
        @foreach ($item as $label => $url)
            <li class="flex min-w-0 items-center gap-1">
                <x-ikon nama="chevron-right" class="size-4 text-netral-400" />
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="truncate hover:text-ugp-700">{{ $label }}</a>
                @else
                    <span class="truncate font-semibold text-netral-900" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
