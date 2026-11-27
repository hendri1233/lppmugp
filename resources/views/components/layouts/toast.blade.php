{{-- Toast notifikasi (pesan sesi sukses/galat) --}}
<div x-data x-init="
        @if (session('sukses')) $store.toast.tampil(@js(session('sukses')), 'sukses'); @endif
        @if (session('galat')) $store.toast.tampil(@js(session('galat')), 'galat', 8000); @endif
        @if (session('status')) $store.toast.tampil(@js(session('status')), 'sukses'); @endif
        @if ($errors->any() && ! session('galat')) $store.toast.tampil('Periksa kembali isian yang ditandai merah.', 'galat', 6000); @endif
    "
    class="pointer-events-none fixed inset-x-0 bottom-20 z-[80] flex flex-col items-center gap-2 px-4 sm:bottom-auto sm:left-auto sm:right-4 sm:top-20 sm:items-end lg:bottom-auto"
    aria-live="polite" aria-atomic="true">
    <template x-for="t in $store.toast.daftar" :key="t.id">
        <div x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
            class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border bg-white p-4 shadow-lg"
            :class="t.jenis === 'galat' ? 'border-red-200' : 'border-green-200'"
            :role="t.jenis === 'galat' ? 'alert' : 'status'">
            <span class="flex size-8 shrink-0 items-center justify-center rounded-full"
                :class="t.jenis === 'galat' ? 'bg-status-ditolak-bg text-status-ditolak-fg' : 'bg-status-disetujui-bg text-status-disetujui-fg'">
                <template x-if="t.jenis === 'galat'"><x-ikon nama="x-circle" class="size-5" /></template>
                <template x-if="t.jenis !== 'galat'"><x-ikon nama="check-circle" class="size-5" /></template>
            </span>
            <p class="flex-1 pt-1 text-[15px] font-medium text-netral-900" x-text="t.pesan"></p>
            <button type="button" @click="$store.toast.tutup(t.id)" class="inline-flex size-8 items-center justify-center rounded-lg text-netral-600 hover:bg-netral-100" aria-label="Tutup pemberitahuan">
                <x-ikon nama="x" class="size-4" />
            </button>
        </div>
    </template>
</div>
