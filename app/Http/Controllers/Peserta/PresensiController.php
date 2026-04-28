<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class PresensiController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('peserta.absensi.index');
    }
}
