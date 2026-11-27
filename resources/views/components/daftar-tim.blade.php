{{-- Daftar tim pelaksana: Ketua (dosen pengusul) + anggota --}}
@props(['p'])
<ol class="space-y-1.5">
    <li class="flex flex-wrap items-baseline gap-x-2">
        <span class="font-semibold">{{ $p->dosen->nama_lengkap }}</span>
        <span class="rounded-full bg-ugp-700 px-2 py-0.5 text-xs font-semibold text-white">Ketua</span>
        <span class="text-sm text-netral-600">NIDN {{ $p->dosen->nidn ?? '-' }}</span>
    </li>
    @foreach ($p->anggota as $a)
        <li class="flex flex-wrap items-baseline gap-x-2">
            <span class="font-medium">{{ $a->nama }}</span>
            <span class="rounded-full bg-ugp-100 px-2 py-0.5 text-xs font-semibold text-ugp-700">Anggota</span>
            <span class="text-sm text-netral-600">NIDN {{ $a->nidn ?: '-' }}{{ $a->program_studi ? ' · '.$a->program_studi : '' }}</span>
            @unless ($a->terdaftar())<span class="text-xs text-netral-600">(diketik manual)</span>@endunless
        </li>
    @endforeach
</ol>
