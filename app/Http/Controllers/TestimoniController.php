<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimoniController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::user()->pelanggan;

        if (!$pelanggan) {
            abort(403, 'Data pelanggan tidak ditemukan.');
        }

        $pesanan = $pelanggan->pesanan()
            ->where('status_pesanan', 'selesai')
            ->whereDoesntHave('testimoni')
            ->orderByDesc('tanggal_pesan')
            ->get();

        $testimoni = $pelanggan->testimoni()
            ->with('pesanan')
            ->orderByDesc('tanggal_testimoni')
            ->get();

        return view('pelanggan.testimoni.index', compact(
            'pesanan',
            'testimoni'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:2000',
        ]);

        $pelanggan = Auth::user()->pelanggan;

        if (!$pelanggan) {
            abort(403, 'Data pelanggan tidak ditemukan.');
        }

        $pesanan = $pelanggan->pesanan()
            ->where('id', $request->pesanan_id)
            ->where('status_pesanan', 'selesai')
            ->firstOrFail();

        if ($pesanan->testimoni()->exists()) {
            return back()->with('error', 'Pesanan ini sudah memiliki testimoni.');
        }

        Testimoni::create([
            'pelanggan_id' => $pelanggan->id,
            'pesanan_id' => $pesanan->id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'tanggal_testimoni' => now(),
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('pelanggan.testimoni.index')
            ->with('success', 'Terima kasih! Testimoni berhasil dikirim dan menunggu persetujuan admin.');
    }
}
