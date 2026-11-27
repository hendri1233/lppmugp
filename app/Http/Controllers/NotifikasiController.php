<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $notifikasi = Notifikasi::query()
            ->where('id_user', $request->user()->id)
            ->when($request->query('filter') === 'belum', fn ($q) => $q->belumDibaca())
            ->latest('created_at')->latest('id')
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('bersama.notifikasi', compact('notifikasi'));
    }

    /** Tandai dibaca lalu buka tautan tujuan. */
    public function buka(Request $request, Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless($notifikasi->id_user === $request->user()->id, 403);

        if (! $notifikasi->dibaca_at) {
            $notifikasi->forceFill(['dibaca_at' => now()])->save();
        }

        $tautan = $notifikasi->tautan;
        // Hanya izinkan tautan internal
        if (! $tautan || ! str_starts_with($tautan, url('/'))) {
            return redirect()->route('notifikasi.index');
        }

        return redirect()->to($tautan);
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        Notifikasi::query()->where('id_user', $request->user()->id)->belumDibaca()->update(['dibaca_at' => now()]);

        return back()->with('sukses', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
