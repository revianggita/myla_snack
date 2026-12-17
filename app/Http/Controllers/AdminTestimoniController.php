<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;

class AdminTestimoniController extends Controller
{
    // Menampilkan seluruh testimoni
    public function index()
    {
        $testimoni = Testimoni::with(['pelanggan', 'pesanan'])
            ->orderByDesc('tanggal_testimoni')
            ->get();

        return view('admin.testimoni.index', compact('testimoni'));
    }

    // Menyetujui atau menolak testimoni
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $testimoni = Testimoni::findOrFail($id);

        $testimoni->update([
            'status' => $request->status,
        ]);

        $pesan = $request->status === 'disetujui'
            ? 'Testimoni berhasil disetujui.'
            : 'Testimoni berhasil ditolak.';

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', $pesan);
    }
}
