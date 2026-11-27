<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as AturanSandi;
use Illuminate\View\View;

class AturUlangKataSandiController extends Controller
{
    public function tampil(Request $request, string $token): View
    {
        return view('auth.atur-ulang-kata-sandi', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', AturanSandi::defaults()],
        ], [], ['password' => 'kata sandi baru', 'email' => 'alamat email']);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $sandi) {
                $user->forceFill(['password' => $sandi, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
                LogAktivitas::catat('reset_sandi', 'Kata sandi diatur ulang melalui email.', $user->id);
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('sukses', __($status));
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
