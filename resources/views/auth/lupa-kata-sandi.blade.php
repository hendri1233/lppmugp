<x-layouts.tamu judul="Lupa Kata Sandi">
    <div class="rounded-2xl border border-netral-200 bg-white p-6 shadow-sm sm:p-8">
        <span class="flex size-12 items-center justify-center rounded-full bg-ugp-100 text-ugp-700"><x-ikon nama="key" class="size-6" /></span>
        <h1 class="mt-4 text-2xl font-bold text-ugp-900">Lupa Kata Sandi?</h1>
        <p class="mt-1 text-netral-600">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru (berlaku 60 menit).</p>

        @if (session('sukses'))
            <x-peringatan tipe="sukses" class="mt-5">{{ session('sukses') }}</x-peringatan>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
            @csrf
            <x-input name="email" type="email" label="Alamat Email" ikon="mail" wajib autofocus autocomplete="email" inputmode="email" placeholder="nama@ugp.ac.id" />
            <x-tombol ukuran="lg" penuh ikon="send">Kirim Tautan Atur Ulang</x-tombol>
        </form>
    </div>
    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="tautan inline-flex items-center gap-1"><x-ikon nama="arrow-left" class="size-4" /> Kembali ke halaman masuk</a>
    </p>
</x-layouts.tamu>
