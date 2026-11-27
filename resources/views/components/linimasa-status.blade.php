{{-- Linimasa: Diajukan → Diverifikasi → Disetujui → Surat Terbit --}}
@props(['p'])
@php
    use App\Enums\StatusPermohonan as S;
    $s = $p->status;
    $terbit = $p->suratTugas !== null;
    $urutan = [S::Draft->value => 0, S::Diajukan->value => 1, S::Revisi->value => 1, S::Diverifikasi->value => 2, S::Disetujui->value => 3, S::Ditolak->value => 3];
    $posisi = $terbit ? 4 : $urutan[$s->value];

    $langkah = [
        ['label' => 'Diajukan', 'ket' => $p->diajukan_at ? tgl_indo($p->diajukan_at, true) : null],
        ['label' => 'Diverifikasi', 'ket' => $p->diverifikasi_at ? tgl_indo($p->diverifikasi_at, true) : null],
        ['label' => $s === S::Ditolak ? 'Ditolak' : 'Disetujui', 'ket' => $p->diputuskan_at ? tgl_indo($p->diputuskan_at, true) : null],
        ['label' => 'Surat Terbit', 'ket' => $terbit ? tgl_indo($p->suratTugas->tanggal_terbit, true) : null],
    ];

    foreach ($langkah as $i => &$l) {
        $no = $i + 1;
        $l['keadaan'] = match (true) {
            $s === S::Ditolak && $no === 3 => 'ditolak',
            $s === S::Ditolak && $no > 3 => 'batal',
            $s === S::Revisi && $no === 2 => 'revisi',
            $no <= $posisi => 'selesai',
            $no === $posisi + 1 => 'aktif',
            default => 'menunggu',
        };
        if ($l['keadaan'] === 'revisi') {
            $l['label'] = 'Perlu Revisi';
        }
    }
    unset($l);

    $gaya = [
        'selesai' => ['bg-sukses text-white', 'check', 'text-status-disetujui-fg'],
        'aktif' => ['bg-ugp-700 text-white ring-4 ring-ugp-100', 'clock', 'text-ugp-700'],
        'revisi' => ['bg-peringatan text-white ring-4 ring-orange-100', 'alert-triangle', 'text-status-revisi-fg'],
        'ditolak' => ['bg-bahaya text-white ring-4 ring-red-100', 'x', 'text-status-ditolak-fg'],
        'menunggu' => ['bg-white text-netral-400 border-2 border-netral-200', null, 'text-netral-600'],
        'batal' => ['bg-netral-100 text-netral-400 border-2 border-netral-200', null, 'text-netral-400'],
    ];
@endphp
<ol class="flex flex-col gap-0 md:flex-row md:items-start" aria-label="Linimasa status permohonan">
    @foreach ($langkah as $i => $l)
        @php [$bulat, $ik, $warnaTeks] = $gaya[$l['keadaan']]; @endphp
        <li class="relative flex gap-3 pb-6 last:pb-0 md:flex-1 md:flex-col md:items-center md:pb-0 md:text-center"
            @if ($l['keadaan'] === 'aktif') aria-current="step" @endif>
            @if (! $loop->last)
                <span aria-hidden="true" @class([
                    'absolute left-[17px] top-9 h-[calc(100%-2.25rem)] w-0.5 md:left-[calc(50%+22px)] md:top-[17px] md:h-0.5 md:w-[calc(100%-44px)]',
                    'bg-sukses' => in_array($l['keadaan'], ['selesai']),
                    'bg-netral-200' => ! in_array($l['keadaan'], ['selesai']),
                ])></span>
            @endif
            <span class="relative z-10 flex size-9 shrink-0 items-center justify-center rounded-full text-sm font-bold {{ $bulat }}">
                @if ($ik)<x-ikon :nama="$ik" class="size-4.5" />@else{{ $i + 1 }}@endif
            </span>
            <div class="min-w-0 pt-1 md:pt-2">
                <p class="font-semibold {{ $warnaTeks }}">{{ $l['label'] }}</p>
                <p class="text-sm text-netral-600">{{ $l['ket'] ?? ($l['keadaan'] === 'aktif' ? 'Sedang diproses' : ($l['keadaan'] === 'revisi' ? 'Menunggu perbaikan Anda' : '—')) }}</p>
            </div>
        </li>
    @endforeach
</ol>
