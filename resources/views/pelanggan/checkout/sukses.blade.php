@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Myla Snack')

@section('content')
<section class="py-5">
    <div class="container">

        <div class="card border-0 shadow-sm rounded-4 mx-auto"
             style="max-width:650px;">

            <div class="card-body p-5 text-center">

                <div class="mb-3" style="font-size:60px;">
                    🎉
                </div>

                <h2 class="mb-2">Pesanan Berhasil Dibuat!</h2>

                <p class="text-secondary">
                    Terima kasih telah memesan di Myla Snack.
                    Pesanan kamu sudah tercatat.
                </p>

                <hr>

                <div class="text-start">

                    <p>
                        <strong>Kode Pesanan:</strong><br>
                        <span class="text-success">
                            {{ $pesanan->kode_pesanan }}
                        </span>
                    </p>

                    <p>
                        <strong>Total Pesanan:</strong><br>
                        Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Pembayaran:</strong><br>
                        {{ ucfirst($pesanan->status_pembayaran) }}
                    </p>

                    <p>
                        <strong>DP / Pembayaran:</strong><br>
                        Rp {{ number_format($pesanan->dp, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Sisa Pembayaran:</strong><br>
                        Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Tanggal Pengambilan:</strong><br>
                        {{ $pesanan->tanggal_pengambilan }}
                    </p>

                    <p>
                        <strong>Waktu Pengambilan:</strong><br>
                        {{ $pesanan->waktu_pengambilan }}
                    </p>

                    <hr>

                    <strong>Produk yang Dipesan:</strong>

                    @foreach($pesanan->detailPesanan as $detail)
                        <div class="d-flex justify-content-between mt-3">
                            <span>
                                {{ $detail->produk->nama_produk }}
                                ({{ $detail->jumlah }} x)
                            </span>

                            <span>
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach

                </div>

                <hr>

                <a href="{{ route('home') }}"
                   class="btn btn-main w-100 mt-3">
                    Kembali ke Beranda
                </a>

            </div>
        </div>

    </div>
</section>
@endsection
