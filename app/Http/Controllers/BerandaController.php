<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('publik.beranda');
    }
}
