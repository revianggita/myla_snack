<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil kategori beserta jumlah produk
        $kategori = Kategori::withCount('produk')
            ->latest()
            ->get();

        // Mengambil 4 produk terbaru yang aktif
        $produk = Produk::where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('pages.home', compact('produk', 'kategori'));
    }
}
