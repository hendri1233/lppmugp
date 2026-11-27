<?php

namespace App\Policies;

use App\Models\Permohonan;
use App\Models\User;

/**
 * Otorisasi permohonan: dosen hanya boleh mengakses miliknya sendiri.
 */
class PermohonanPolicy
{
    public function view(User $user, Permohonan $p): bool
    {
        return $user->isAdmin() || $user->isPimpinan() || $p->id_user === $user->id
            || ($user->isDosen() && $p->adalahAnggota($user)); // anggota tim boleh melihat & mengunduh surat
    }

    public function update(User $user, Permohonan $p): bool
    {
        return $user->isDosen() && $p->id_user === $user->id && $p->bisaDiubahDosen();
    }

    public function cancel(User $user, Permohonan $p): bool
    {
        return $user->isDosen() && $p->id_user === $user->id && $p->bisaDibatalkan();
    }

    public function unduhSurat(User $user, Permohonan $p): bool
    {
        return $this->view($user, $p);
    }
}
