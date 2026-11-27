{{-- Tampilan paginasi bawaan (Paginator::defaultView) --}}
@if ($paginator->hasPages() || $paginator->total() > 10)
    <nav class="flex flex-col items-center justify-between gap-3 px-1 sm:flex-row" aria-label="Navigasi halaman">
        <p class="text-sm text-netral-600">
            Menampilkan <span class="font-semibold text-netral-900">{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}</span>
            dari <span class="font-semibold text-netral-900">{{ $paginator->total() }}</span> data
        </p>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" class="flex items-center gap-2 text-sm" data-tanpa-memuat>
                @foreach (request()->except(['per_halaman', 'page']) as $k => $v)
                    @if (is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                @endforeach
                <label for="per-halaman" class="text-netral-600">Baris</label>
                <select id="per-halaman" name="per_halaman" onchange="this.form.submit()" class="min-h-10 rounded-lg border border-netral-200 bg-white px-2 py-1.5 text-sm">
                    @foreach (config('lppm.per_halaman') as $n)
                        <option value="{{ $n }}" @selected($paginator->perPage() == $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </form>
            @if ($paginator->hasPages())
                <ul class="flex items-center gap-1">
                    <li>
                        @if ($paginator->onFirstPage())
                            <span class="inline-flex size-10 items-center justify-center rounded-lg text-netral-400" aria-disabled="true" aria-label="Sebelumnya"><x-ikon nama="chevron-left" /></span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex size-10 items-center justify-center rounded-lg text-ugp-700 hover:bg-ugp-100" aria-label="Halaman sebelumnya"><x-ikon nama="chevron-left" /></a>
                        @endif
                    </li>
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <li class="hidden sm:block"><span class="inline-flex size-10 items-center justify-center text-netral-600">…</span></li>
                        @endif
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                <li @class(['hidden sm:block' => abs($page - $paginator->currentPage()) > 1])>
                                    @if ($page == $paginator->currentPage())
                                        <span class="inline-flex size-10 items-center justify-center rounded-lg bg-ugp-700 font-semibold text-white" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="inline-flex size-10 items-center justify-center rounded-lg font-medium text-netral-900 hover:bg-ugp-100" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    @endforeach
                    <li>
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex size-10 items-center justify-center rounded-lg text-ugp-700 hover:bg-ugp-100" aria-label="Halaman berikutnya"><x-ikon nama="chevron-right" /></a>
                        @else
                            <span class="inline-flex size-10 items-center justify-center rounded-lg text-netral-400" aria-disabled="true" aria-label="Berikutnya"><x-ikon nama="chevron-right" /></span>
                        @endif
                    </li>
                </ul>
            @endif
        </div>
    </nav>
@endif
