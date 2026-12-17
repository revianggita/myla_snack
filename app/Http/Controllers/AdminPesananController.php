<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\VoucherPelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminPesananController extends Controller
{
    // Daftar seluruh pesanan
    public function index(Request $request)
    {
        $query = Pesanan::with('pelanggan');

        // Pencarian kode pesanan atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pelanggan) use ($search) {
                        $pelanggan->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Filter pembayaran
        if ($request->filled('pembayaran')) {
            $query->where('status_pembayaran', $request->pembayaran);
        }

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        $jumlahPesanan = Pesanan::count();

        $pesananBelumBayar = Pesanan::where(
            'status_pembayaran',
            'belum_bayar'
        )->count();

        $pesananLunas = Pesanan::where(
            'status_pembayaran',
            'lunas'
        )->count();

        $pesanan = $query
            ->orderByDesc('tanggal_pesan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan.index', compact(
            'pesanan',
            'jumlahPesanan',
            'pesananBelumBayar',
            'pesananLunas'
        ));
    }

    // Detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'pelanggan',
            'detailPesanan.produk',
            'voucherDiperoleh'
        ])->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    // Perbarui pembayaran dan status pesanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,dp,lunas',
            'status_pesanan' => 'required|in:menunggu,diproses,siap_diambil,selesai,dibatalkan',
        ]);

        DB::transaction(function () use ($request, $id) {

            $pesanan = Pesanan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusPembayaran = $request->status_pembayaran;
            $statusPesanan = $request->status_pesanan;

            $pesanan->status_pembayaran = $statusPembayaran;
            $pesanan->status_pesanan = $statusPesanan;

            // Hitung kembali sisa pembayaran
            if ($statusPembayaran === 'lunas') {
                $pesanan->sisa_pembayaran = 0;
            } elseif ($statusPembayaran === 'dp') {
                $pesanan->sisa_pembayaran = max(
                    0,
                    (float) $pesanan->total_harga - (float) $pesanan->dp
                );
            } else {
                $pesanan->sisa_pembayaran = (float) $pesanan->total_harga;
            }

            $pesanan->save();

            // Voucher hanya untuk pesanan yang lunas,
            // tidak dibatalkan, dan minimal Rp500.000.
            if (
                $statusPembayaran === 'lunas' &&
                $statusPesanan !== 'dibatalkan' &&
                (float) $pesanan->total_harga >= 500000
            ) {
                $sudahAdaVoucher = VoucherPelanggan::where(
                    'pesanan_id',
                    $pesanan->id
                )->exists();

                if (!$sudahAdaVoucher) {
                    do {
                        $kodeVoucher = 'MYLA-' .
                            Str::upper(Str::random(8));
                    } while (
                        VoucherPelanggan::where(
                            'kode_voucher',
                            $kodeVoucher
                        )->exists()
                    );

                    VoucherPelanggan::create([
                        'pelanggan_id' => $pesanan->pelanggan_id,
                        'pesanan_id' => $pesanan->id,
                        'kode_voucher' => $kodeVoucher,
                        'nominal_diskon' => 50000,
                        'minimal_belanja' => 500000,
                        'status' => 'tersedia',
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.pesanan.show', $id)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }
}
