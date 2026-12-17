<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Pelanggan;
use App\Models\NotifikasiPelanggan;

class PengaduanController extends Controller
{
    // ==========================
    // PELANGGAN
    // ==========================

    public function index()
    {
        $pelanggan = Pelanggan::where('user_id', auth()->id())
            ->firstOrFail();

        $pengaduan = Pengaduan::where('pelanggan_id', $pelanggan->id)
            ->orderBy('tanggal_pengaduan', 'desc')
            ->get();

        return view('pelanggan.pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        return view('pelanggan.pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subjek' => 'required|string|max:150',
            'pesan' => 'required|string',
        ]);

        $pelanggan = Pelanggan::where('user_id', auth()->id())
            ->firstOrFail();

        Pengaduan::create([
            'pelanggan_id' => $pelanggan->id,
            'subjek' => $request->subjek,
            'pesan' => $request->pesan,
            'status_pengaduan' => 'baru',
            'tanggal_pengaduan' => now(),
        ]);

        return redirect()
            ->route('pelanggan.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    // ==========================
    // ADMIN
    // ==========================

    // Menampilkan dan memfilter pengaduan
    public function adminIndex(Request $request)
    {
        $request->validate([
            'cari' => 'nullable|string|max:100',
            'status' => 'nullable|in:baru,diproses,selesai',
        ]);

        // Ringkasan seluruh pengaduan
        $totalPengaduan = Pengaduan::count();

        $pengaduanBaru = Pengaduan::where(
            'status_pengaduan',
            'baru'
        )->count();

        $pengaduanSelesai = Pengaduan::where(
            'status_pengaduan',
            'selesai'
        )->count();

        // Query daftar pengaduan
        $query = Pengaduan::with('pelanggan');

        // Pencarian berdasarkan nama pelanggan atau subjek
        if ($request->filled('cari')) {
            $kataKunci = trim($request->cari);

            $query->where(function ($q) use ($kataKunci) {
                $q->where('subjek', 'like', '%' . $kataKunci . '%')
                    ->orWhereHas('pelanggan', function ($pelangganQuery) use ($kataKunci) {
                        $pelangganQuery->where(
                            'nama',
                            'like',
                            '%' . $kataKunci . '%'
                        );
                    });
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where(
                'status_pengaduan',
                $request->status
            );
        }

        // Tampilkan 10 data per halaman
        $pengaduan = $query
            ->orderBy('tanggal_pengaduan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengaduan.index', compact(
            'pengaduan',
            'totalPengaduan',
            'pengaduanBaru',
            'pengaduanSelesai'
        ));
    }

    // Menampilkan detail pengaduan
    public function adminShow($id)
    {
        $pengaduan = Pengaduan::with('pelanggan')
            ->findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }


    // Memberikan tanggapan dan memperbarui status
    public function adminUpdate(Request $request, $id)
    {
        $request->validate([
            'tanggapan_admin' => 'required|string',
            'status_pengaduan' => 'required|in:baru,diproses,selesai',
        ]);

        $pengaduan = Pengaduan::with('pelanggan')
            ->findOrFail($id);

        $tanggapanLama = $pengaduan->tanggapan_admin;
        $statusLama = $pengaduan->status_pengaduan;

        $tanggapanBaru = $request->tanggapan_admin;
        $statusBaru = $request->status_pengaduan;

        // Periksa apakah ada perubahan
        $adaTanggapanBaru = $tanggapanLama !== $tanggapanBaru;
        $adaPerubahanStatus = $statusLama !== $statusBaru;

        // Simpan perubahan pengaduan
        $pengaduan->update([
            'tanggapan_admin' => $tanggapanBaru,
            'status_pengaduan' => $statusBaru,
        ]);

        // Buat notifikasi jika ada perubahan
        if ($adaTanggapanBaru || $adaPerubahanStatus) {

            $judul = 'Pembaruan Pengaduan';

            $pesan = '';

            if ($adaTanggapanBaru) {
                $pesan .= 'Admin telah memberikan tanggapan: '
                    . $tanggapanBaru;
            }

            if ($adaPerubahanStatus) {
                if ($pesan !== '') {
                    $pesan .= ' ';
                }

                $pesan .= 'Status pengaduan Anda sekarang: '
                    . ucfirst($statusBaru) . '.';
            }

            NotifikasiPelanggan::create([
                'pelanggan_id' => $pengaduan->pelanggan_id,
                'judul' => $judul,
                'pesan' => $pesan,
                'jenis' => 'pengaduan',
                'pengaduan_id' => $pengaduan->id,
                'sudah_dibaca' => false,
                'tanggal_notifikasi' => now(),
            ]);
        }

        return redirect()
            ->route('admin.pengaduan.show', $pengaduan->id)
            ->with('success', 'Tanggapan pengaduan berhasil disimpan.');
    }
}
