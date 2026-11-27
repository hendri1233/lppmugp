@props(['name' => 'proposal', 'label' => 'Berkas Proposal (PDF)', 'wajib' => false, 'berkasSaatIni' => null, 'tautanSaatIni' => null, 'maksMb' => 5])
@php $galat = $errors->first($name); @endphp
<div x-data="unggahBerkas({{ (int) $maksMb }})" {{ $attributes->only('class') }}>
    <span class="label-input" id="label-{{ $name }}">
        {{ $label }} @if ($wajib)<span class="text-bahaya" aria-hidden="true">*</span>@endif
    </span>

    @if ($berkasSaatIni)
        <div class="mb-3 flex flex-wrap items-center gap-3 rounded-lg border border-netral-200 bg-netral-100/60 px-4 py-3 text-sm" x-show="!berkas">
            <x-ikon nama="file-text" class="size-5 text-ugp-700" />
            <span class="min-w-0 flex-1 break-all"><span class="text-netral-600">Berkas saat ini:</span> <strong>{{ $berkasSaatIni }}</strong></span>
            @if ($tautanSaatIni)
                <a href="{{ $tautanSaatIni }}" target="_blank" rel="noopener" class="tautan inline-flex items-center gap-1">Lihat <x-ikon nama="external-link" class="size-4" /></a>
            @endif
        </div>
    @endif

    <label for="f-{{ $name }}"
        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed px-6 py-8 text-center transition"
        :class="seret ? 'border-ugp-500 bg-ugp-100' : '{{ $galat ? 'border-bahaya bg-red-50/50' : 'border-ugp-200 bg-ugp-50 hover:border-ugp-500 hover:bg-ugp-100/60' }}'"
        x-show="!berkas"
        @dragover.prevent="seret = true" @dragleave.prevent="seret = false" @drop.prevent="lepas($event)">
        <span class="flex size-12 items-center justify-center rounded-full bg-white text-ugp-700 shadow-sm">
            <x-ikon nama="upload-cloud" class="size-6" />
        </span>
        <span class="text-base font-semibold text-netral-900">
            Seret berkas PDF ke sini atau <span class="text-ugp-700 underline">klik untuk memilih</span>
        </span>
        <span class="text-sm text-netral-600">Format PDF, maksimal {{ $maksMb }} MB{{ $berkasSaatIni ? '. Kosongkan jika tidak ingin mengganti.' : '' }}</span>
        <input id="f-{{ $name }}" x-ref="input" type="file" name="{{ $name }}" accept="application/pdf,.pdf" class="sr-only"
            aria-labelledby="label-{{ $name }}" @if ($galat) aria-invalid="true" aria-describedby="f-{{ $name }}-galat" @endif
            @change="pilih($event.target.files)">
    </label>

    <div x-show="berkas" x-cloak class="rounded-xl border border-ugp-200 bg-white p-4 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-red-50 text-bahaya-tua">
                <x-ikon nama="file-text" class="size-6" />
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate font-semibold" x-text="berkas?.name"></p>
                <p class="text-sm text-netral-600" x-text="berkas ? ukuran(berkas.size) + ' · siap diunggah' : ''"></p>
            </div>
            <button type="button" @click="hapus()" x-show="!mengunggah"
                class="inline-flex size-11 items-center justify-center rounded-lg text-netral-600 hover:bg-red-50 hover:text-bahaya-tua"
                aria-label="Hapus berkas yang dipilih">
                <x-ikon nama="trash" />
            </button>
        </div>
        <div x-show="mengunggah" class="mt-3">
            <div class="mb-1 flex justify-between text-sm text-netral-600"><span>Mengunggah…</span><span x-text="kemajuan + '%'"></span></div>
            <div class="h-2 overflow-hidden rounded-full bg-ugp-100" role="progressbar" aria-label="Kemajuan unggah" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="kemajuan">
                <div class="h-full rounded-full bg-ugp-700 transition-all duration-200" :style="'width:' + kemajuan + '%'"></div>
            </div>
        </div>
    </div>

    <p x-show="galat" x-cloak class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-bahaya-tua" role="alert">
        <x-ikon nama="alert-triangle" class="mt-0.5 size-4" /> <span x-text="galat"></span>
    </p>
    @if ($galat)
        <p id="f-{{ $name }}-galat" class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-bahaya-tua" role="alert" x-show="!galat">
            <x-ikon nama="alert-triangle" class="mt-0.5 size-4" /> {{ $galat }}
        </p>
    @endif
</div>
