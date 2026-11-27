<div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
    <img src="{{ logo_url() }}" alt="Logo Universitas Gajah Putih" class="size-11 rounded-full bg-white p-0.5">
    <div class="leading-tight">
        <p class="text-lg font-bold">LPPM UGP</p>
        <p class="text-xs text-white/70">Universitas Gajah Putih</p>
    </div>
</div>
<nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Navigasi samping">
    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/60">Menu {{ $user->labelRole() }}</p>
    <ul class="space-y-1">
        @foreach (array_merge($menu, $menuTambahan) as [$label, $rute, $ikon, $pola])
            @php $aktif = request()->routeIs(...(array) $pola); @endphp
            @if ($loop->index === count($menu) && count($menuTambahan))
                <li class="px-3 pb-2 pt-4 text-[11px] font-semibold uppercase tracking-wider text-white/60">Lainnya</li>
            @endif
            <li>
                <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                    class="relative flex min-h-11 items-center gap-3 rounded-lg px-3 text-[15px] font-medium transition {{ $aktif ? 'bg-ugp-700 text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    @if ($aktif)<span class="absolute inset-y-1.5 left-0 w-1 rounded-r-full bg-emas-500" aria-hidden="true"></span>@endif
                    <x-ikon :nama="$ikon" class="size-5" />
                    <span>{{ $label }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
<div class="border-t border-white/10 p-3">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-[15px] font-medium text-white/85 hover:bg-white/10 hover:text-white">
            <x-ikon nama="log-out" /> Keluar
        </button>
    </form>
</div>
