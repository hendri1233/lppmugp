<x-layouts.tamu judul="Atur Ulang Kata Sandi">
    <div class="rounded-2xl border border-netral-200 bg-white p-6 shadow-sm sm:p-8">
        <span class="flex size-12 items-center justify-center rounded-full bg-ugp-100 text-ugp-700"><x-ikon nama="lock" class="size-6" /></span>
        <h1 class="mt-4 text-2xl font-bold text-ugp-900">Buat Kata Sandi Baru</h1>
        <p class="mt-1 text-netral-600">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-input name="email" type="email" label="Alamat Email" :value="$email" wajib autocomplete="email" />
            <x-input name="password" type="password" label="Kata Sandi Baru" wajib autocomplete="new-password" />
            <x-input name="password_confirmation" type="password" label="Ulangi Kata Sandi Baru" wajib autocomplete="new-password" />
            <x-tombol ukuran="lg" penuh ikon="save">Simpan Kata Sandi</x-tombol>
        </form>
    </div>
</x-layouts.tamu>
