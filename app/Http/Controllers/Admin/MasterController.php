<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Data master: program studi/fakultas dan tahun akademik. */
class MasterController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.master.index', [
            'prodi' => ProgramStudi::query()->orderBy('fakultas')->orderBy('nama')->get(),
            'tahun' => TahunAkademik::query()->orderByDesc('tanggal_mulai')->get(),
            'tab' => $request->query('tab', 'prodi') === 'tahun' ? 'tahun' : 'prodi',
        ]);
    }

    public function simpanProdi(Request $request): RedirectResponse
    {
        ProgramStudi::query()->create($this->validasiProdi($request));

        return redirect()->route('admin.master.index', ['tab' => 'prodi'])->with('sukses', 'Program studi berhasil ditambahkan.');
    }

    public function ubahProdi(Request $request, ProgramStudi $prodi): RedirectResponse
    {
        $prodi->update($this->validasiProdi($request, $prodi));

        return redirect()->route('admin.master.index', ['tab' => 'prodi'])->with('sukses', 'Program studi berhasil diperbarui.');
    }

    public function hapusProdi(ProgramStudi $prodi): RedirectResponse
    {
        $prodi->delete();

        return redirect()->route('admin.master.index', ['tab' => 'prodi'])->with('sukses', 'Program studi berhasil dihapus.');
    }

    public function simpanTahun(Request $request): RedirectResponse
    {
        $data = $this->validasiTahun($request);
        DB::transaction(function () use ($data) {
            if ($data['aktif']) {
                TahunAkademik::query()->update(['aktif' => false]);
            }
            TahunAkademik::query()->create($data);
        });

        return redirect()->route('admin.master.index', ['tab' => 'tahun'])->with('sukses', 'Tahun akademik berhasil ditambahkan.');
    }

    public function ubahTahun(Request $request, TahunAkademik $tahun): RedirectResponse
    {
        $data = $this->validasiTahun($request, $tahun);
        DB::transaction(function () use ($data, $tahun) {
            if ($data['aktif']) {
                TahunAkademik::query()->whereKeyNot($tahun->id)->update(['aktif' => false]);
            }
            $tahun->update($data);
        });

        return redirect()->route('admin.master.index', ['tab' => 'tahun'])->with('sukses', 'Tahun akademik berhasil diperbarui.');
    }

    public function hapusTahun(TahunAkademik $tahun): RedirectResponse
    {
        $tahun->delete();

        return redirect()->route('admin.master.index', ['tab' => 'tahun'])->with('sukses', 'Tahun akademik berhasil dihapus.');
    }

    private function validasiProdi(Request $request, ?ProgramStudi $p = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('program_studi', 'nama')->ignore($p?->id)],
            'fakultas' => ['required', 'string', 'max:100'],
        ], [], ['nama' => 'nama program studi']);
    }

    private function validasiTahun(Request $request, ?TahunAkademik $t = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/', Rule::unique('tahun_akademik', 'nama')->ignore($t?->id)],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ], [
            'nama.regex' => 'Format tahun akademik harus seperti 2026/2027.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ], ['nama' => 'tahun akademik']);
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
