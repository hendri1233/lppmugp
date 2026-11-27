<x-layouts.app judul="Log Aktivitas" :breadcrumb="['Log Aktivitas' => null]">
    <x-judul-halaman judul="Log Aktivitas" sub="Jejak login dan aksi penting pengguna. Perubahan status permohonan tercatat di riwayat masing-masing permohonan." />
    <x-kartu padat>
        <form method="GET" class="flex gap-2 border-b border-netral-200 p-4 sm:p-5" data-tanpa-memuat>
            <label for="q" class="sr-only">Cari log</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari aksi, keterangan, atau nama" class="kolom-input flex-1">
            <x-tombol ikon="search">Cari</x-tombol>
        </form>
        <x-tabel label="Log aktivitas">
            <x-slot:kepala>
                <tr><th scope="col" class="px-5 py-3">Waktu</th><th scope="col" class="px-3 py-3">Pengguna</th><th scope="col" class="px-3 py-3">Aksi</th><th scope="col" class="px-3 py-3">Keterangan</th><th scope="col" class="px-5 py-3">IP</th></tr>
            </x-slot:kepala>
            @forelse ($log as $l)
                <tr>
                    <td class="whitespace-nowrap px-5 py-3 text-sm">{{ tgl_indo($l->created_at, true, true) }}</td>
                    <td class="px-3 py-3">{{ $l->pengguna?->nama_lengkap ?? '—' }}</td>
                    <td class="px-3 py-3"><code class="rounded bg-netral-100 px-1.5 py-0.5 text-sm">{{ $l->aksi }}</code></td>
                    <td class="px-3 py-3 text-sm">{{ $l->keterangan }}</td>
                    <td class="px-5 py-3 text-sm text-netral-600">{{ $l->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="5"><x-kosong judul="Belum ada log" ikon="activity" /></td></tr>
            @endforelse
        </x-tabel>
        <div class="border-t border-netral-200 p-4">{{ $log->links() }}</div>
    </x-kartu>
</x-layouts.app>
