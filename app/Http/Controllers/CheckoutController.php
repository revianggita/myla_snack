<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Produk;
use App\Models\VoucherPelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('pelanggan.keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = collect($keranjang)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        $pelanggan = auth()->user()->pelanggan;

        if (!$pelanggan) {
            abort(404, 'Data pelanggan tidak ditemukan.');
        }

        $voucherTersedia = VoucherPelanggan::where(
            'pelanggan_id',
            $pelanggan->id
        )
            ->where('status', 'tersedia')
            ->where(function ($query) {
                $query->whereNull('tanggal_kedaluwarsa')
                    ->orWhere('tanggal_kedaluwarsa', '>', now());
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pelanggan.checkout.index', compact(
            'keranjang',
            'total',
            'pelanggan',
            'voucherTersedia'
        ));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'customer') {
            abort(403, 'Hanya pelanggan yang dapat membuat pesanan.');
        }

        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('pelanggan.keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $produkList = Produk::whereIn('id', array_keys($keranjang))
            ->where('status', 'aktif')
            ->get()
            ->keyBy('id');

        if ($produkList->count() !== count($keranjang)) {
            return redirect()
                ->route('pelanggan.keranjang.index')
                ->with('error', 'Ada produk yang sudah tidak tersedia.');
        }

        // Hitung subtotal berdasarkan harga terbaru dari database
        $total = 0;

        foreach ($keranjang as $id => $item) {
            $total += (float) $produkList[$id]->harga
                * (int) $item['jumlah'];
        }

        $request->validate([
            'tanggal_pengambilan' => 'required|date|after_or_equal:today',
            'waktu_pengambilan' => 'required|date_format:H:i',
            'catatan' => 'nullable|string|max:1000',
            'jenis_pembayaran' => 'required|in:dp,lunas',
            'metode_pembayaran' => 'required|in:qris,transfer',
            'voucher_id' => 'nullable|integer',
            'dp' => 'nullable|numeric|min:0.01',
        ]);

        $pelanggan = auth()->user()->pelanggan;

        if (!$pelanggan) {
            abort(404, 'Data pelanggan tidak ditemukan.');
        }

        $pesanan = DB::transaction(function () use (
            $keranjang,
            $produkList,
            $pelanggan,
            $request,
            $total
        ) {
            $voucher = null;
            $diskon = 0;

            // Periksa voucher yang dipilih pelanggan
            if ($request->filled('voucher_id')) {
                $voucher = VoucherPelanggan::where(
                    'id',
                    $request->voucher_id
                )
                    ->where('pelanggan_id', $pelanggan->id)
                    ->where('status', 'tersedia')
                    ->where(function ($query) {
                        $query->whereNull('tanggal_kedaluwarsa')
                            ->orWhere('tanggal_kedaluwarsa', '>', now());
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$voucher) {
                    throw ValidationException::withMessages([
                        'voucher_id' => 'Voucher tidak tersedia, sudah digunakan, atau sudah kedaluwarsa.',
                    ]);
                }

                if ($total < (float) $voucher->minimal_belanja) {
                    throw ValidationException::withMessages([
                        'voucher_id' => 'Subtotal belanja belum memenuhi minimal penggunaan voucher.',
                    ]);
                }

                $diskon = min(
                    (float) $voucher->nominal_diskon,
                    $total
                );
            }

            // Total akhir setelah diskon
            $totalAkhir = max(0, $total - $diskon);

            // Validasi nominal DP terhadap total setelah diskon
            if ($request->jenis_pembayaran === 'dp') {
                if (
                    !$request->filled('dp') ||
                    (float) $request->dp >= $totalAkhir
                ) {
                    throw ValidationException::withMessages([
                        'dp' => 'Nominal DP harus diisi dan kurang dari total setelah diskon.',
                    ]);
                }

                $nominalDp = (float) $request->dp;
            } else {
                $nominalDp = $totalAkhir;
            }

            do {
                $kodePesanan = 'ML-' . Str::upper(Str::random(10));
            } while (
                Pesanan::where('kode_pesanan', $kodePesanan)->exists()
            );

            $pesanan = Pesanan::create([
                'pelanggan_id' => $pelanggan->id,
                'kode_pesanan' => $kodePesanan,
                'tanggal_pesan' => now(),
                'tanggal_pengambilan' => $request->tanggal_pengambilan,
                'waktu_pengambilan' => $request->waktu_pengambilan,
                'total_harga' => $totalAkhir,
                'dp' => $nominalDp,
                'sisa_pembayaran' => $totalAkhir - $nominalDp,
                'status_pembayaran' => 'belum_bayar',
                'status_pesanan' => 'menunggu',
                'catatan' => $request->catatan,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // Simpan rincian produk
            foreach ($keranjang as $id => $item) {
                $produk = $produkList[$id];

                $harga = (float) $produk->harga;
                $jumlah = (int) $item['jumlah'];

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $harga * $jumlah,
                ]);
            }

            // Tandai voucher sebagai sudah digunakan
            if ($voucher) {
                $voucher->update([
                    'status' => 'digunakan',
                    'pesanan_penggunaan_id' => $pesanan->id,
                    'tanggal_digunakan' => now(),
                ]);
            }

            return $pesanan;
        });

        session()->forget('keranjang');

        return redirect()->route(
            'pelanggan.pembayaran.index',
            ['id' => $pesanan->id]
        );
    }
}
