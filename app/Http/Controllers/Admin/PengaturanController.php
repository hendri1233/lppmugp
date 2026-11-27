<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Services\TemplatProposal;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Pengaturan kop surat, penandatangan, penomoran, dan notifikasi. */
class PengaturanController extends Controller
{
    public function edit(): View
    {
        $templat = app(TemplatProposal::class);

        return view('admin.pengaturan', [
            'atur' => Pengaturan::semua(),
            'templatBawaan' => collect(TemplatProposal::JENIS)->mapWithKeys(fn ($l, $j) => [$j => $templat->adalahBawaan($j)]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_universitas' => ['required', 'string', 'max:150'],
            'nama_lembaga' => ['required', 'string', 'max:200'],
            'alamat_lembaga' => ['required', 'string', 'max:300'],
            'kontak_lembaga' => ['nullable', 'string', 'max:300'],
            'nama_penandatangan' => ['required', 'string', 'max:100'],
            'jabatan_penandatangan' => ['required', 'string', 'max:150'],
            'nidn_penandatangan' => ['nullable', 'string', 'max:30'],
            'prefiks_nomor' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9.\-\/]+$/'],
            'kota_terbit' => ['required', 'string', 'max:60'],
            'paragraf_pembuka' => ['required', 'string', 'max:1000'],
            'paragraf_penutup' => ['required', 'string', 'max:1500'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:1024'],
            'templat_penelitian' => ['nullable', 'file', 'mimes:docx,doc,pdf', 'max:5120'],
            'templat_pengabdian' => ['nullable', 'file', 'mimes:docx,doc,pdf', 'max:5120'],
        ], [
            'templat_penelitian.mimes' => 'Templat harus berformat DOCX, DOC, atau PDF.',
            'templat_pengabdian.mimes' => 'Templat harus berformat DOCX, DOC, atau PDF.',
            'templat_penelitian.max' => 'Ukuran templat maksimal 5 MB.',
            'templat_pengabdian.max' => 'Ukuran templat maksimal 5 MB.',
            'prefiks_nomor.regex' => 'Prefiks hanya boleh berisi huruf, angka, titik, tanda hubung, dan garis miring.',
            'logo.mimes' => 'Logo harus berformat PNG atau JPG.',
            'logo.max' => 'Ukuran logo maksimal 1 MB.',
        ], ['prefiks_nomor' => 'prefiks nomor surat']);

        unset($data['logo'], $data['templat_penelitian'], $data['templat_pengabdian']);

        // Templat proposal unggahan admin (disimpan privat, diunduh lewat rute berotorisasi)
        foreach (array_keys(TemplatProposal::JENIS) as $jenis) {
            $kunci = TemplatProposal::kunci($jenis);
            $lama = Pengaturan::ambil($kunci);
            if ($request->hasFile($kunci)) {
                $f = $request->file($kunci);
                $data[$kunci] = $f->storeAs('templat', $jenis.'-'.Str::random(8).'.'.$f->extension(), 'local');
            } elseif ($request->boolean('bawaan_'.$jenis)) {
                $data[$kunci] = '';
            }
            if (array_key_exists($kunci, $data) && $lama && $lama !== $data[$kunci]) {
                Storage::disk('local')->delete($lama);
            }
        }
        $data['email_notifikasi_aktif'] = $request->boolean('email_notifikasi_aktif') ? '1' : '0';

        if ($request->hasFile('logo')) {
            $folder = public_path('img/unggahan');
            File::ensureDirectoryExists($folder);
            $nama = 'logo-'.Str::random(10).'.'.$request->file('logo')->extension();
            $request->file('logo')->move($folder, $nama);

            $lama = Pengaturan::ambil('logo_path');
            if ($lama && str_starts_with($lama, 'img/unggahan/') && is_file(public_path($lama))) {
                @unlink(public_path($lama));
            }
            $data['logo_path'] = 'img/unggahan/'.$nama;
        }
        if ($request->boolean('hapus_logo')) {
            $data['logo_path'] = '';
        }

        Pengaturan::simpan($data);
        LogAktivitas::catat('ubah_pengaturan', 'Memperbarui pengaturan lembaga dan surat.');

        return back()->with('sukses', 'Pengaturan berhasil disimpan.');
    }
}
