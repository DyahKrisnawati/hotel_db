<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class PemesananController extends Controller
{
    public function index()
    {
        return Pemesanan::with('kamar')->where(
            'user_id', auth()->id()
        )->get();
    }

    public function store(Request $request)
    {
        return Pemesanan::create([
            'user_id' => auth()->id(),
            'kamar_id' => $request->kamar_id,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'total_harga' => $request->total_harga
        ]);
    }
}
