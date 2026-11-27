@props(['p'])
<ol class="space-y-0">
    @foreach ($p->riwayatStatus->reverse() as $r)
        <li class="relative flex gap-4 pb-5 last:pb-0">
            @if (! $loop->last)<span class="absolute left-[15px] top-8 h-[calc(100%-1.5rem)] w-px bg-netral-200" aria-hidden="true"></span>@endif
            @php
                $warna = match ($r->status_baru) {
                    'revisi' => 'bg-status-revisi-bg text-status-revisi-fg',
                    'ditolak', 'dibatalkan' => 'bg-status-ditolak-bg text-status-ditolak-fg',
                    'disetujui', 'terbit' => 'bg-status-disetujui-bg text-status-disetujui-fg',
                    'diverifikasi' => 'bg-status-diverifikasi-bg text-status-diverifikasi-fg',
                    'diajukan' => 'bg-status-diajukan-bg text-status-diajukan-fg',
                    default => 'bg-status-draf-bg text-status-draf-fg',
                };
                $ikon = match ($r->status_baru) {
                    'revisi' => 'alert-triangle', 'ditolak', 'dibatalkan' => 'x', 'disetujui' => 'check',
                    'terbit' => 'file-check', 'diverifikasi' => 'shield-check', 'diajukan' => 'send', default => 'file',
                };
            @endphp
            <span class="relative z-10 flex size-8 shrink-0 items-center justify-center rounded-full {{ $warna }}"><x-ikon :nama="$ikon" class="size-4" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-netral-900">
                    {{ $r->status_lama ? $r->labelLama().' → ' : '' }}{{ $r->labelBaru() }}
                </p>
                <p class="text-sm text-netral-600">{{ tgl_indo($r->created_at, false, true) }} · oleh {{ $r->pelaku?->nama_lengkap ?? 'Sistem' }}</p>
                @if ($r->catatan)
                    <p class="mt-1.5 whitespace-pre-line rounded-lg bg-netral-100 px-3 py-2 text-[15px] text-netral-900">{{ $r->catatan }}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
