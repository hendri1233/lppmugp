@props(['jumlah' => 0, 'daftar' => collect()])
<div class="relative" x-data="{ buka: false }" @keydown.escape="buka = false" @click.outside="buka = false">
    <button type="button" @click="buka = !buka" :aria-expanded="buka"
        class="relative inline-flex size-11 items-center justify-center rounded-lg text-netral-600 hover:bg-ugp-100 hover:text-ugp-700"
        aria-label="Notifikasi{{ $jumlah ? ', '.$jumlah.' belum dibaca' : '' }}">
        <x-ikon nama="bell" class="size-6" />
        @if ($jumlah)
            <span class="absolute right-1 top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-bahaya px-1 text-[11px] font-bold text-white ring-2 ring-white">{{ $jumlah > 99 ? '99+' : $jumlah }}</span>
        @endif
    </button>
    <div x-show="buka" x-cloak x-transition.origin.top.right
        class="fixed inset-x-3 top-16 z-50 mt-1 overflow-hidden rounded-xl border border-netral-200 bg-white shadow-xl sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:w-96">
        <div class="flex items-center justify-between border-b border-netral-200 px-4 py-3">
            <p class="font-bold text-ugp-900">Notifikasi</p>
            @if ($jumlah)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}" data-tanpa-memuat>
                    @csrf
                    <button class="text-sm font-semibold text-ugp-700 hover:underline">Tandai semua dibaca</button>
                </form>
            @endif
        </div>
        <ul class="max-h-96 divide-y divide-netral-200 overflow-y-auto">
            @forelse ($daftar as $n)
                <li>
                    <a href="{{ route('notifikasi.buka', $n) }}" class="flex gap-3 px-4 py-3 hover:bg-ugp-50 {{ $n->dibaca_at ? '' : 'bg-ugp-50/70' }}">
                        <span class="mt-1.5 size-2 shrink-0 rounded-full {{ $n->dibaca_at ? 'bg-transparent' : 'bg-ugp-700' }}" aria-hidden="true"></span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-netral-900">{{ $n->judul }}@unless ($n->dibaca_at)<span class="sr-only"> (belum dibaca)</span>@endunless</span>
                            <span class="line-clamp-2 block text-sm text-netral-600">{{ $n->pesan }}</span>
                            <span class="mt-0.5 block text-xs text-netral-600">{{ $n->created_at->locale('id')->diffForHumans() }}</span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-sm text-netral-600">Belum ada notifikasi.</li>
            @endforelse
        </ul>
        <a href="{{ route('notifikasi.index') }}" class="block border-t border-netral-200 px-4 py-3 text-center text-sm font-semibold text-ugp-700 hover:bg-ugp-50">Lihat semua notifikasi</a>
    </div>
</div>
