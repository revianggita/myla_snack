<?php

namespace App\Http\Controllers;

use App\Models\Kategori;

class KategoriController extends Controller
{
    public function show($id)
    {
        // Ambil kategori berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // Ambil produk aktif yang termasuk kategori tersebut
        $produk = $kategori->produk()
            ->where('status', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        return view('kategori.show', compact('kategori', 'produk'));
    }
}
