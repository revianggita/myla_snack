<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('pages.home', compact('produk'));
    }
}
