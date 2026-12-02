<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TemplatImporDosen;
use App\Http\Controllers\Controller;
use App\Imports\DosenImport;
use App\Models\LogAktivitas;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['role' => ['nullable', Rule::in(array_keys(User::LABEL_ROLE))]]);
        $kata = $request->query('q');

        $pengguna = User::query()
            ->when(filled($kata), fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%{$kata}%")
                ->orWhere('username', 'like', "%{$kata}%")
                ->orWhere('nidn', 'like', "%{$kata}%")
                ->orWhere('email', 'like', "%{$kata}%")))
            ->when($request->query('role'), fn ($q, $r) => $q->where('role', $r))
            ->when($request->query('aktif') !== null && $request->query('aktif') !== '', fn ($q) => $q->where('aktif', $request->boolean('aktif')))
            ->withCount('permohonan')
            ->orderBy('role')->orderBy('nama_lengkap')
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function create(): View
    {
        return view('admin.pengguna.form', ['u' => new User(['role' => 'dosen', 'aktif' => true]), 'daftarProdi' => $this->prodi()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['password'] = $request->input('password');
        $u = User::query()->create($data);
        LogAktivitas::catat('tambah_pengguna', "Menambah pengguna {$u->username} ({$u->role}).");

        return redirect()->route('admin.pengguna.index')->with('sukses', "Pengguna {$u->nama_lengkap} berhasil ditambahkan.");
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.form', ['u' => $pengguna, 'daftarProdi' => $this->prodi()]);
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $data = $this->validasi($request, $pengguna);

        if ($pengguna->id === $request->user()->id && $data['role'] !== $pengguna->role) {
            return back()->withInput()->with('galat', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }
        if ($pengguna->isAdmin() && $data['role'] !== 'admin' && $this->adminAktifLain($pengguna) === 0) {
            return back()->withInput()->with('galat', 'Peran admin terakhir tidak dapat diubah. Tambahkan admin lain terlebih dahulu.');
        }
        if (filled($request->input('password'))) {
            $data['password'] = $request->input('password');
        }

        $pengguna->fill($data)->save();
        LogAktivitas::catat('ubah_pengguna', "Mengubah data pengguna {$pengguna->username}.");

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        if ($pengguna->isAdmin() && $this->adminAktifLain($pengguna) === 0) {
            return back()->with('galat', 'Admin terakhir tidak dapat dihapus.');
        }
        if ($pengguna->permohonan()->withTrashed()->exists()
            || \App\Models\SuratTugas::query()->where('diterbitkan_oleh', $pengguna->id)->exists()) {
            return back()->with('galat', 'Pengguna ini sudah memiliki data permohonan/surat sehingga tidak dapat dihapus. Gunakan "Nonaktifkan".');
        }

        $nama = $pengguna->nama_lengkap;
        $pengguna->delete();
        LogAktivitas::catat('hapus_pengguna', "Menghapus pengguna {$nama}.");

        return back()->with('sukses', "Pengguna {$nama} berhasil dihapus.");
    }

    public function ubahStatus(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }
        if ($pengguna->aktif && $pengguna->isAdmin() && $this->adminAktifLain($pengguna) === 0) {
            return back()->with('galat', 'Admin aktif terakhir tidak dapat dinonaktifkan.');
        }

        $pengguna->forceFill(['aktif' => ! $pengguna->aktif])->save();
        LogAktivitas::catat('status_pengguna', ($pengguna->aktif ? 'Mengaktifkan' : 'Menonaktifkan')." {$pengguna->username}.");

        return back()->with('sukses', "Akun {$pengguna->nama_lengkap} ".($pengguna->aktif ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function resetSandi(User $pengguna): RedirectResponse
    {
        $sandiBaru = 'Ugp#'.Str::upper(Str::random(3)).random_int(1000, 9999);
        $pengguna->forceFill(['password' => $sandiBaru, 'remember_token' => Str::random(60)])->save();
        LogAktivitas::catat('reset_sandi_admin', "Mengatur ulang kata sandi {$pengguna->username}.");

        return back()->with('info', "Kata sandi baru untuk {$pengguna->nama_lengkap}: {$sandiBaru} — sampaikan kepada pengguna dan minta segera menggantinya. Kata sandi ini hanya ditampilkan sekali.");
    }

    public function templat(): BinaryFileResponse
    {
        return Excel::download(new TemplatImporDosen, 'templat-impor-dosen.xlsx');
    }

    public function impor(Request $request): RedirectResponse
    {
        $request->validate(
            ['berkas' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:2048']],
            ['berkas.mimes' => 'Berkas impor harus berformat XLSX, XLS, atau CSV.', 'berkas.required' => 'Pilih berkas Excel/CSV yang akan diimpor.']
        );

        $impor = new DosenImport;
        Excel::import($impor, $request->file('berkas'));
        LogAktivitas::catat('impor_dosen', "Impor dosen: {$impor->berhasil} berhasil, ".count($impor->galat).' gagal.');

        $pesan = "{$impor->berhasil} akun dosen berhasil diimpor.";
        $kembali = redirect()->route('admin.pengguna.index')->with('sukses', $pesan);
        if ($impor->galat) {
            $kembali->with('daftarGalatImpor', array_slice($impor->galat, 0, 20));
        }

        return $kembali;
    }

    private function validasi(Request $request, ?User $u = null): array
    {
        $role = $request->input('role');
        if ($role === 'dosen') {
            $request->merge(['username' => $request->input('nidn')]);
        }

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(array_keys(User::LABEL_ROLE))],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($u?->id)],
            'nidn' => [$role === 'dosen' ? 'required' : 'nullable', 'nullable', 'digits_between:8,20', Rule::unique('users', 'nidn')->ignore($u?->id)],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('users', 'email')->ignore($u?->id)],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'jabatan_fungsional' => ['nullable', 'string', 'max:50'],
            'aktif' => ['nullable', 'boolean'],
            'password' => [$u ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ], [
            'nidn.required' => 'NIDN wajib diisi untuk akun dosen.',
            'nidn.digits_between' => 'NIDN harus berupa angka 8–20 digit.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -.',
        ], ['nama_lengkap' => 'nama lengkap', 'role' => 'peran', 'password' => 'kata sandi', 'no_hp' => 'nomor HP']);

        unset($data['password']);
        $data['aktif'] = $request->boolean('aktif', true);
        $data['nidn'] = filled($data['nidn'] ?? null) ? $data['nidn'] : null;
        $data['email'] = filled($data['email'] ?? null) ? $data['email'] : null;

        return $data;
    }

    private function adminAktifLain(User $kecuali): int
    {
        return User::query()->where('role', 'admin')->where('aktif', true)->whereKeyNot($kecuali->id)->count();
    }

    private function prodi()
    {
        return ProgramStudi::query()->orderBy('nama')->pluck('nama');
    }
}
