<x-layouts.app judul="Kuesioner Kepuasan" :breadcrumb="['Kuesioner Kepuasan (SUS)' => null]">
    <x-judul-halaman judul="Kuesioner Kepuasan Pengguna" sub="System Usability Scale (SUS) — 10 pernyataan singkat, sekitar 2 menit." />

    @if ($sudahIsi)
        <x-peringatan tipe="info" class="mb-6">Anda sudah pernah mengisi kuesioner ini. Anda tetap boleh mengisi lagi setelah sesi uji berikutnya.</x-peringatan>
    @endif

    <form method="POST" action="{{ route('sus.simpan') }}" class="max-w-4xl space-y-4">
        @csrf
        <x-peringatan tipe="info">Pilih angka <strong>1 (Sangat Tidak Setuju)</strong> sampai <strong>5 (Sangat Setuju)</strong> sesuai pengalaman Anda menggunakan sistem ini.</x-peringatan>

        @foreach ($pernyataan as $no => $teks)
            <fieldset class="rounded-xl border bg-white p-5 shadow-sm {{ $errors->has('q'.$no) ? 'border-bahaya' : 'border-netral-200' }}">
                <legend class="sr-only">Pernyataan {{ $no }}</legend>
                <p class="font-semibold text-netral-900"><span class="mr-1 text-ugp-700">{{ $no }}.</span> {{ $teks }}</p>
                <div class="mt-4 grid grid-cols-5 gap-2">
                    @foreach (range(1, 5) as $n)
                        <label class="group cursor-pointer">
                            <input type="radio" name="q{{ $no }}" value="{{ $n }}" class="peer sr-only" required @checked(old('q'.$no) == $n)>
                            <span class="flex min-h-12 items-center justify-center rounded-lg border-2 border-netral-200 text-lg font-bold text-netral-600 transition group-hover:border-ugp-200 peer-checked:border-ugp-700 peer-checked:bg-ugp-700 peer-checked:text-white peer-focus-visible:ring-3 peer-focus-visible:ring-ugp-500/40">{{ $n }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="mt-1.5 flex justify-between text-xs text-netral-600"><span>Sangat tidak setuju</span><span>Sangat setuju</span></div>
                @error('q'.$no)<p class="mt-2 text-sm font-medium text-bahaya-tua" role="alert">{{ $message }}</p>@enderror
            </fieldset>
        @endforeach

        <x-kartu>
            <x-area-teks name="saran" label="Saran atau masukan (opsional)" baris="3" maxlength="1000" />
        </x-kartu>

        <div class="flex justify-end"><x-tombol ukuran="lg" ikon="send">Kirim Jawaban</x-tombol></div>
    </form>
</x-layouts.app>
