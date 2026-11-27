<?php

use App\Models\Pengaturan;
use Illuminate\Support\Carbon;

if (! function_exists('tgl_indo')) {
    /** Format tanggal Indonesia: "20 November 2026" (panjang) atau "20/11/2026" (pendek). */
    function tgl_indo($tanggal, bool $pendek = false, bool $denganJam = false): string
    {
        if (blank($tanggal)) {
            return '-';
        }
        $c = $tanggal instanceof DateTimeInterface ? Carbon::instance($tanggal) : Carbon::parse($tanggal);
        $c = $c->locale('id');
        if ($pendek) {
            return $c->format($denganJam ? 'd/m/Y H:i' : 'd/m/Y');
        }

        return $c->translatedFormat($denganJam ? 'j F Y, H:i' : 'j F Y').($denganJam ? ' WIB' : '');
    }
}

if (! function_exists('rentang_tgl')) {
    /** "1–5 Desember 2026" atau "28 November – 3 Desember 2026". */
    function rentang_tgl($mulai, $selesai): string
    {
        $m = Carbon::parse($mulai)->locale('id');
        $s = Carbon::parse($selesai)->locale('id');
        if ($m->isSameDay($s)) {
            return tgl_indo($m);
        }
        if ($m->isSameMonth($s)) {
            return $m->format('j').'–'.$s->translatedFormat('j F Y');
        }
        if ($m->isSameYear($s)) {
            return $m->translatedFormat('j F').' – '.$s->translatedFormat('j F Y');
        }

        return tgl_indo($m).' – '.tgl_indo($s);
    }
}

if (! function_exists('bulan_romawi')) {
    function bulan_romawi(int $bulan): string
    {
        return ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$bulan] ?? '';
    }
}

if (! function_exists('ukuran_berkas')) {
    function ukuran_berkas(int $byte): string
    {
        if ($byte >= 1048576) {
            return number_format($byte / 1048576, 1, ',', '.').' MB';
        }

        return number_format(max(1, $byte / 1024), 0, ',', '.').' KB';
    }
}

if (! function_exists('pengaturan')) {
    function pengaturan(string $kunci, ?string $bawaan = null): ?string
    {
        return Pengaturan::ambil($kunci, $bawaan);
    }
}

if (! function_exists('logo_url')) {
    /** URL logo untuk tampilan web: logo unggahan > public/img/logo-ugp.png > placeholder SVG. */
    function logo_url(): string
    {
        $unggahan = Pengaturan::ambil('logo_path');
        if ($unggahan && is_file(public_path($unggahan))) {
            return asset($unggahan);
        }
        if (is_file(public_path('img/logo-ugp.png'))) {
            return asset('img/logo-ugp.png');
        }

        return asset('img/logo-ugp-placeholder.svg');
    }
}

if (! function_exists('logo_data_uri')) {
    /** Logo sebagai data URI untuk PDF (dompdf). */
    function logo_data_uri(): string
    {
        $unggahan = Pengaturan::ambil('logo_path');
        $kandidat = array_filter([
            $unggahan ? public_path($unggahan) : null,
            public_path('img/logo-ugp.png'),
            public_path('img/logo-ugp-placeholder.svg'),
        ]);
        foreach ($kandidat as $path) {
            if (is_file($path)) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                // PNG/JPG di PDF butuh ekstensi GD; jika tidak ada, pakai placeholder SVG
                if (in_array($ext, ['png', 'jpg', 'jpeg'], true) && ! extension_loaded('gd')) {
                    continue;
                }
                $mime = match ($ext) {
                    'svg' => 'image/svg+xml',
                    'jpg', 'jpeg' => 'image/jpeg',
                    default => 'image/png',
                };

                return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($path));
            }
        }

        return '';
    }
}
