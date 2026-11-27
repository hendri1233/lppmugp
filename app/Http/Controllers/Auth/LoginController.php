<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAKS_PERCOBAAN = 5;
    private const DURASI_KUNCI = 300; // 5 menit

    public function tampil(): View
    {
        return view('auth.masuk');
    }

    public function masuk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [], ['username' => 'Username/NIDN', 'password' => 'kata sandi']);

        $kunci = 'masuk:'.Str::lower(trim($data['username'])).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $detik = RateLimiter::availableIn($kunci);
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan masuk yang gagal. Silakan coba lagi dalam '.max(1, (int) ceil($detik / 60)).' menit.',
            ]);
        }

        $masukan = trim($data['username']);
        $user = User::query()->where('username', $masukan)->orWhere('nidn', $masukan)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($kunci, self::DURASI_KUNCI);
            LogAktivitas::catat('login_gagal', 'Percobaan masuk gagal untuk "'.mb_substr($masukan, 0, 50).'".', $user?->id);

            throw ValidationException::withMessages(['username' => 'Username atau kata sandi salah.']);
        }

        if (! $user->aktif) {
            RateLimiter::hit($kunci, self::DURASI_KUNCI);
            throw ValidationException::withMessages(['username' => 'Akun Anda tidak aktif. Silakan hubungi Admin LPPM.']);
        }

        RateLimiter::clear($kunci);
        Auth::login($user, $request->boolean('ingat'));
        $request->session()->regenerate();
        LogAktivitas::catat('login', 'Masuk ke sistem.', $user->id);

        return redirect()->to($this->tujuan($request, $user))
            ->with('sukses', 'Selamat datang, '.$user->nama_lengkap.'.');
    }

    /** Gunakan URL yang dituju sebelumnya hanya jika sesuai peran pengguna. */
    private function tujuan(Request $request, User $user): string
    {
        $intended = $request->session()->pull('url.intended');
        if ($intended) {
            $path = '/'.ltrim((string) parse_url($intended, PHP_URL_PATH), '/');
            $milikPeranLain = collect(['dosen', 'admin', 'pimpinan'])
                ->reject(fn ($r) => $r === $user->role)
                ->contains(fn ($r) => str_contains($path, '/'.$r.'/') || str_ends_with($path, '/'.$r));
            if (! $milikPeranLain) {
                return $intended;
            }
        }

        return $user->ruteDasbor();
    }

    public function keluar(Request $request): RedirectResponse
    {
        LogAktivitas::catat('logout', 'Keluar dari sistem.');
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Anda telah keluar dari sistem.');
    }
}
