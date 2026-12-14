<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CekStatusController extends Controller
{
    public function index(Request $request)
    {
        // ?no=TFX-... mengisi dan langsung mencari (berguna untuk QR code nanti)
        return view('cek-status', ['noAwal' => (string) $request->query('no', '')]);
    }
}