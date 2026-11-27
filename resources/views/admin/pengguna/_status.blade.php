@if ($u->aktif)
    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-disetujui-bg px-2.5 py-1 text-[13px] font-semibold text-status-disetujui-fg"><x-ikon nama="check-circle" class="size-3.5" /> Aktif</span>
@else
    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-draf-bg px-2.5 py-1 text-[13px] font-semibold text-status-draf-fg"><x-ikon nama="power" class="size-3.5" /> Nonaktif</span>
@endif
