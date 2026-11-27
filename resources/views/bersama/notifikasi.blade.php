<x-layouts.app judul="Notifikasi" :breadcrumb="['Notifikasi' => null]">
    <x-judul-halaman judul="Notifikasi" sub="Pemberitahuan perubahan status permohonan dan surat tugas.">
        <x-slot:aksi>
            @if (($notifBelumDibaca ?? 0) > 0)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf
                    <x-tombol varian="sekunder" ikon="check">Tandai Semua Dibaca</x-tombol>
                </form>
            @endif
        </x-slot:aksi>
    </x-judul-halaman>

    <div class="mb-4 flex gap-1 rounded-xl border border-netral-200 bg-white p-1 sm:inline-flex">
        <a href="{{ route('notifikasi.index') }}" class="flex min-h-11 flex-1 items-center justify-center rounded-lg px-4 font-semibold {{ request('filter') !== 'belum' ? 'bg-ugp-700 text-white' : 'text-netral-600 hover:bg-ugp-50' }}">Semua</a>
        <a href="{{ route('notifikasi.index', ['filter' => 'belum']) }}" class="flex min-h-11 flex-1 items-center justify-center rounded-lg px-4 font-semibold {{ request('filter') === 'belum' ? 'bg-ugp-700 text-white' : 'text-netral-600 hover:bg-ugp-50' }}">Belum Dibaca</a>
    </div>

    <x-kartu padat>
        @forelse ($notifikasi as $n)
            <a href="{{ route('notifikasi.buka', $n) }}" class="flex gap-4 border-b border-netral-200 px-5 py-4 last:border-0 hover:bg-ugp-50 sm:px-6 {{ $n->dibaca_at ? '' : 'bg-ugp-50/70' }}">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full {{ $n->dibaca_at ? 'bg-netral-100 text-netral-600' : 'bg-ugp-700 text-white' }}"><x-ikon nama="bell" /></span>
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <span class="font-semibold text-netral-900">{{ $n->judul }}</span>
                        @unless ($n->dibaca_at)<span class="rounded-full bg-ugp-700 px-2 py-0.5 text-xs font-semibold text-white">Baru</span>@endunless
                    </span>
                    <span class="mt-0.5 block text-netral-600">{{ $n->pesan }}</span>
                    <span class="mt-1 block text-sm text-netral-600">{{ tgl_indo($n->created_at, false, true) }}</span>
                </span>
                <x-ikon nama="chevron-right" class="mt-2 text-netral-400" />
            </a>
        @empty
            <x-kosong judul="Belum ada notifikasi" pesan="Pemberitahuan akan muncul di sini saat status permohonan berubah." ikon="bell" />
        @endforelse
        @if ($notifikasi->total())
            <div class="border-t border-netral-200 p-4">{{ $notifikasi->links() }}</div>
        @endif
    </x-kartu>
</x-layouts.app>
