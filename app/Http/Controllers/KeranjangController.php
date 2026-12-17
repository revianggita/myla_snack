<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        $total = collect($keranjang)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        return view('pelanggan.keranjang.index', compact(
            'keranjang',
            'total'
        ));
    }

    public function tambah(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::where('status', 'aktif')
            ->findOrFail($id);

        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah'] += (int) $request->jumlah;
        } else {
            $keranjang[$id] = [
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga' => (float) $produk->harga,
                'foto' => $produk->foto,
                'jumlah' => (int) $request->jumlah,
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('pelanggan.keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $produk = Produk::where('status', 'aktif')->find($id);

        if (!$produk) {
            unset($keranjang[$id]);
            session()->put('keranjang', $keranjang);

            return back()->with('error', 'Produk sudah tidak tersedia.');
        }

        $keranjang[$id]['jumlah'] = (int) $request->jumlah;
        $keranjang[$id]['harga'] = (float) $produk->harga;

        session()->put('keranjang', $keranjang);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$id]);

        session()->put('keranjang', $keranjang);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
