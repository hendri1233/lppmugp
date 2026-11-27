<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Arahkan ke URL tujuan dengan pesan sukses. Untuk permintaan XHR (unggah dengan
     * bilah kemajuan) kembalikan JSON berisi URL tujuan; pesan tetap disimpan di sesi.
     */
    protected function selesai(Request $request, string $url, string $pesan): RedirectResponse|JsonResponse
    {
        session()->flash('sukses', $pesan);

        return $request->ajax() ? response()->json(['redirect' => $url]) : redirect()->to($url);
    }

    /** Jumlah baris per halaman (10/25/50). */
    protected function perHalaman(Request $request): int
    {
        $n = (int) $request->query('per_halaman', 10);

        return in_array($n, config('lppm.per_halaman'), true) ? $n : 10;
    }
}
