<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::where('status', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        return view('produk.index', compact('produk'));
    }

    public function show($id)
    {
        $produk = Produk::where('status', 'aktif')
            ->findOrFail($id);

        return view('produk.show', compact('produk'));
    }
}
