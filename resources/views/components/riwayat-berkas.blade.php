@props(['p'])
@if ($p->riwayatBerkas->count() > 1)
    <x-kartu judul="Versi Berkas Proposal" ikon="history" sub="Berkas lama tetap tersimpan setiap kali proposal diunggah ulang." padat>
        <ul class="divide-y divide-netral-200">
            @foreach ($p->riwayatBerkas as $b)
                <li class="flex flex-wrap items-center gap-3 px-5 py-3 sm:px-6">
                    <x-ikon nama="file-text" class="size-5 text-bahaya-tua" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium">{{ $b->nama_file_asli }} @if ($loop->first)<span class="ml-1 rounded-full bg-ugp-100 px-2 py-0.5 text-xs font-semibold text-ugp-700">Terbaru</span>@endif</p>
                        <p class="text-sm text-netral-600">{{ tgl_indo($b->created_at, false, true) }} · {{ ukuran_berkas($b->ukuran) }}</p>
                    </div>
                    <a href="{{ route('berkas.proposal-versi', $b) }}" target="_blank" rel="noopener" class="tautan inline-flex min-h-11 items-center gap-1 text-sm">Lihat <x-ikon nama="external-link" class="size-4" /></a>
                </li>
            @endforeach
        </ul>
    </x-kartu>
@endif
