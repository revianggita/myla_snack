<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\NotifikasiPelanggan;

class NotifikasiPelangganController extends Controller
{
    // Menampilkan daftar notifikasi pelanggan
    public function index()
    {
        $pelanggan = Pelanggan::where('user_id', auth()->id())
            ->firstOrFail();

        $notifikasi = NotifikasiPelanggan::where(
            'pelanggan_id',
            $pelanggan->id
        )
            ->orderBy('tanggal_notifikasi', 'desc')
            ->paginate(10);

        return view('pelanggan.notifikasi.index', compact('notifikasi'));
    }

    // Menandai notifikasi sebagai sudah dibaca
    public function baca($id)
    {
        $pelanggan = Pelanggan::where('user_id', auth()->id())
            ->firstOrFail();

        $notifikasi = NotifikasiPelanggan::where(
            'pelanggan_id',
            $pelanggan->id
        )->findOrFail($id);

        $notifikasi->update([
            'sudah_dibaca' => true,
        ]);

        return redirect()->route('pelanggan.notifikasi.index')
            ->with('success', 'Notifikasi telah dibaca.');
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function bacaSemua()
    {
        $pelanggan = Pelanggan::where('user_id', auth()->id())
            ->firstOrFail();

        NotifikasiPelanggan::where('pelanggan_id', $pelanggan->id)
            ->where('sudah_dibaca', false)
            ->update([
                'sudah_dibaca' => true,
            ]);

        return redirect()->route('pelanggan.notifikasi.index')
            ->with('success', 'Semua notifikasi telah dibaca.');
    }
}
