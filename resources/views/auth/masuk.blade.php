<x-layouts.tamu judul="Masuk">
    <div class="rounded-2xl border border-netral-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-7 text-center">
            <img src="{{ logo_url() }}" alt="Logo Universitas Gajah Putih" class="mx-auto size-20 rounded-full bg-white shadow-sm ring-4 ring-ugp-100">
            <h1 class="mt-4 text-2xl font-bold text-ugp-900">LPPM UGP Takengon</h1>
            <p class="mt-1 text-netral-600">Sistem Permohonan Surat Tugas Penelitian dan PkM</p>
        </div>

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-5" x-data="{ lihat: false }">
            @csrf
            <x-input name="username" label="Username / NIDN" ikon="user" wajib autofocus autocomplete="username"
                autocapitalize="none" spellcheck="false" placeholder="Contoh: 0101018001" />

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="f-password" class="label-input mb-0">Kata Sandi <span class="text-bahaya" aria-hidden="true">*</span></label>
                    <a href="{{ route('password.request') }}" class="tautan text-sm">Lupa kata sandi?</a>
                </div>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-netral-400"><x-ikon nama="lock" /></span>
                    <input id="f-password" name="password" :type="lihat ? 'text' : 'password'" type="password" required aria-required="true"
                        autocomplete="current-password" class="kolom-input pl-10 pr-12" placeholder="Masukkan kata sandi">
                    <button type="button" @click="lihat = !lihat" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-lg text-netral-600 hover:text-ugp-700"
                        :aria-label="lihat ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :aria-pressed="lihat">
                        <span x-show="!lihat"><x-ikon nama="eye" /></span>
                        <span x-show="lihat" x-cloak><x-ikon nama="eye-off" /></span>
                    </button>
                </div>
            </div>

            <label class="flex min-h-11 cursor-pointer items-center gap-3 text-[15px]">
                <input type="checkbox" name="ingat" value="1" class="size-5 rounded border-netral-400 accent-ugp-700" @checked(old('ingat'))>
                Ingat saya di perangkat ini
            </label>

            <x-tombol ukuran="lg" penuh ikon-kanan="arrow-right">Masuk ke Sistem</x-tombol>
        </form>
    </div>
    <p class="mt-6 text-center text-sm text-netral-600">
        Belum punya akun atau lupa username? Hubungi Admin LPPM UGP.<br>
        <a href="{{ route('beranda') }}" class="tautan mt-2 inline-flex items-center gap-1"><x-ikon nama="arrow-left" class="size-4" /> Kembali ke beranda</a>
    </p>
</x-layouts.tamu>
