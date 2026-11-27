<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    public function __invoke(Request $request): View
    {
        $kata = $request->query('q');
        $log = LogAktivitas::query()->with('pengguna')
            ->when(filled($kata), fn ($q) => $q->where(fn ($w) => $w
                ->where('aksi', 'like', "%{$kata}%")
                ->orWhere('keterangan', 'like', "%{$kata}%")
                ->orWhereHas('pengguna', fn ($u) => $u->where('nama_lengkap', 'like', "%{$kata}%"))))
            ->latest('created_at')->latest('id')
            ->paginate($this->perHalaman($request))
            ->withQueryString();

        return view('admin.log', compact('log'));
    }
}
