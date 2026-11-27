@php $diriSendiri = $u->id === auth()->id(); @endphp
<div class="inline-flex flex-wrap justify-end gap-1" x-data>
    <x-tombol :href="route('admin.pengguna.edit', $u)" varian="teks" ukuran="sm" ikon="pencil">Ubah</x-tombol>
    @unless ($diriSendiri)
        <x-tombol type="button" varian="teks" ukuran="sm" ikon="key" @click="$dispatch('buka-modal', 'reset-{{ $u->id }}')">Reset Sandi</x-tombol>
        <x-tombol type="button" varian="teks" ukuran="sm" ikon="power" @click="$dispatch('buka-modal', 'status-{{ $u->id }}')">{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</x-tombol>
        @if (($u->permohonan_count ?? 1) === 0)
            <x-tombol type="button" varian="teks" ukuran="sm" ikon="trash" class="text-bahaya-tua hover:bg-red-50" @click="$dispatch('buka-modal', 'hapus-{{ $u->id }}')">Hapus</x-tombol>
        @endif
    @endunless
</div>
@unless ($diriSendiri)
    @once('modal-pengguna-'.$u->id)
        <x-modal-konfirmasi :id="'reset-'.$u->id" judul="Atur ulang kata sandi?" :pesan="'Kata sandi baru akan dibuat untuk '.$u->nama_lengkap.' dan ditampilkan sekali di layar.'"
            :aksi="route('admin.pengguna.reset-sandi', $u)" tombol="Atur Ulang Sandi" ikon="key" warna-ikon="biru" />
        <x-modal-konfirmasi :id="'status-'.$u->id" :judul="$u->aktif ? 'Nonaktifkan akun ini?' : 'Aktifkan akun ini?'"
            :pesan="$u->aktif ? $u->nama_lengkap.' tidak akan bisa masuk ke sistem sampai diaktifkan kembali.' : $u->nama_lengkap.' akan dapat masuk kembali ke sistem.'"
            :aksi="route('admin.pengguna.status', $u)" :tombol="$u->aktif ? 'Nonaktifkan' : 'Aktifkan'" :varian="$u->aktif ? 'bahaya' : 'utama'" ikon="power" :warna-ikon="$u->aktif ? 'merah' : 'biru'" />
        @if (($u->permohonan_count ?? 1) === 0)
            <x-modal-konfirmasi :id="'hapus-'.$u->id" judul="Hapus pengguna ini?" :pesan="'Akun '.$u->nama_lengkap.' akan dihapus permanen.'"
                :aksi="route('admin.pengguna.destroy', $u)" metode="DELETE" tombol="Hapus" varian="bahaya" ikon="trash" warna-ikon="merah" />
        @endif
    @endonce
@endunless
