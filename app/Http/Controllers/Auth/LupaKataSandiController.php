<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class LupaKataSandiController extends Controller
{
    public function tampil(): View
    {
        return view('auth.lupa-kata-sandi');
    }

    public function kirim(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']], [], ['email' => 'alamat email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()->withErrors(['email' => __($status)]);
        }

        LogAktivitas::catat('minta_reset_sandi', 'Permintaan atur ulang kata sandi untuk '.$request->input('email'));

        // Pesan sama untuk email terdaftar/tidak, agar daftar email tidak bocor
        return back()->with('sukses', 'Jika email tersebut terdaftar, tautan atur ulang kata sandi telah dikirim. Periksa kotak masuk Anda (tautan berlaku 60 menit).');
    }
}
