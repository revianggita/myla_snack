<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Pengaduan;

class AdminController extends Controller
{
    public function index()
    {
        $jumlahProduk = Produk::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahPesanan = Pesanan::count();
        $jumlahPengaduan = Pengaduan::count();

        return view('admin.dashboard', compact(
            'jumlahProduk',
            'jumlahPelanggan',
            'jumlahPesanan',
            'jumlahPengaduan'
        ));
    }
}
