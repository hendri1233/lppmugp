<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('bersama.profil', [
            'user' => $request->user(),
            'daftarProdi' => ProgramStudi::query()->orderBy('nama')->pluck('nama'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'jabatan_fungsional' => ['nullable', 'string', 'max:50'],
            'program_studi' => ['nullable', 'string', 'max:100'],
        ], ['no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -, minimal 8 digit.']);

        $user->fill($data)->save();
        LogAktivitas::catat('ubah_profil', 'Memperbarui profil.');

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function kataSandi(Request $request): RedirectResponse
    {
        $request->validate([
            'sandi_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults(), 'different:sandi_lama'],
        ], [
            'sandi_lama.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ], ['sandi_lama' => 'kata sandi saat ini', 'password' => 'kata sandi baru']);

        $request->user()->forceFill(['password' => Hash::make($request->input('password'))])->save();
        $request->session()->regenerate();
        LogAktivitas::catat('ubah_sandi', 'Mengubah kata sandi.');

        return back()->with('sukses', 'Kata sandi berhasil diubah.');
    }
}
