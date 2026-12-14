<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SukuCadang;

class SukuCadangApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => SukuCadang::orderBy('kode')
                ->get(['kode', 'nama', 'kategori', 'stok', 'stok_minimum', 'harga']),
        ]);
    }
}