<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class PembayaranController extends Controller
{
    public function index($id)
    {
        $pesanan = Pesanan::with('detailPesanan.produk')
            ->whereHas('pelanggan', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->findOrFail($id);

        return view('pelanggan.pembayaran.index', compact('pesanan'));
    }
}