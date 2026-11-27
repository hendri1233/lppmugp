<?php

namespace App\Http\Controllers;

use App\Services\TemplatProposal;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Unduh templat proposal (untuk semua pengguna yang sudah masuk). */
class TemplatProposalController extends Controller
{
    public function __invoke(string $jenis, TemplatProposal $templat): BinaryFileResponse
    {
        abort_unless(array_key_exists($jenis, TemplatProposal::JENIS), 404);

        return response()->download($templat->path($jenis), $templat->namaUnduhan($jenis));
    }
}
