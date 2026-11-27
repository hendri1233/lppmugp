<?php

namespace App\Http\Controllers;

use App\Models\SusResponden;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Kuesioner System Usability Scale (SUS) dan rekap hasilnya. */
class SusController extends Controller
{
    public function form(Request $request): View
    {
        return view('bersama.sus-form', [
            'pernyataan' => SusResponden::PERNYATAAN,
            'sudahIsi' => SusResponden::query()->where('id_user', $request->user()->id)->exists(),
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $aturan = ['saran' => ['nullable', 'string', 'max:1000']];
        $pesan = [];
        foreach (range(1, 10) as $i) {
            $aturan["q{$i}"] = ['required', 'integer', 'between:1,5'];
            $pesan["q{$i}.required"] = "Pernyataan nomor {$i} belum dijawab.";
        }
        $data = $request->validate($aturan, $pesan);

        $jawaban = [];
        foreach (range(1, 10) as $i) {
            $jawaban[$i] = (int) $data["q{$i}"];
        }

        $user = $request->user();
        SusResponden::query()->create([
            'id_user' => $user->id,
            'nama_responden' => $user->nama_lengkap,
            'peran' => $user->role,
            'jawaban' => $jawaban,
            'skor' => SusResponden::hitungSkor($jawaban),
            'saran' => $data['saran'] ?? null,
        ]);

        return redirect()->to($user->ruteDasbor())->with('sukses', 'Terima kasih! Jawaban kuesioner Anda telah tersimpan.');
    }

    public function hasil(Request $request): View
    {
        $responden = SusResponden::query()->latest()->get();
        $rataPerPeran = $responden->groupBy('peran')->map(fn ($g) => round($g->avg('skor'), 2));
        $rata = $responden->count() ? round($responden->avg('skor'), 2) : null;

        return view('admin.sus', [
            'responden' => $responden,
            'rata' => $rata,
            'kategori' => $rata !== null ? SusResponden::kategori($rata) : null,
            'rataPerPeran' => $rataPerPeran,
            'pernyataan' => SusResponden::PERNYATAAN,
        ]);
    }

    public function hapus(SusResponden $responden): RedirectResponse
    {
        $responden->delete();

        return back()->with('sukses', 'Data responden berhasil dihapus.');
    }
}
