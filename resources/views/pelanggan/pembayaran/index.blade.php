@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mx-auto"
        style="max-width: 650px;">

        <div class="card-body p-4">

            <h3 class="mb-3">Pembayaran Pesanan</h3>

            <p>Kode Pesanan: <strong>{{ $pesanan->kode_pesanan }}</strong></p>

            <p>Total Pesanan:
                <strong>Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
            </p>

            <p>Nominal yang harus dibayar:
                <strong>Rp{{ number_format($pesanan->dp, 0, ',', '.') }}</strong>
            </p>

            <hr>

            @if($pesanan->metode_pembayaran === 'qris')
            <div class="text-center">
                <h5 class="fw-bold mb-3">Pembayaran QRIS Myla Snack</h5>
                <p class="text-muted">
                    Silakan scan barcode QRIS Myla Snack untuk melakukan pembayaran.
                </p>

                <img
                    src="{{ asset('images/qris-myla.png') }}"
                    alt="Barcode QRIS Myla Snack"
                    class="img-fluid rounded-3 border p-2"
                    style="max-width: 350px;">

                <p class="small text-muted mt-3">
                    Scan barcode menggunakan aplikasi pembayaran yang mendukung QRIS.
                </p>
            </div>
            @endif

            <hr>


            <div class="text-center mt-4">
                <p class="mb-3">
                    Setelah melakukan pembayaran, silakan konfirmasi
                    kepada admin Myla Snack melalui WhatsApp.
                </p>

                @php
                // Ganti dengan nomor WhatsApp admin Myla Snack
                $nomorAdmin = '6281234567890';

                $pesan = "Halo Admin Myla Snack, saya ingin mengonfirmasi pembayaran.\n\n"
                . "Kode Pesanan: " . $pesanan->kode_pesanan . "\n"
                . "Total Pesanan: Rp" . number_format($pesanan->total_harga, 0, ',', '.') . "\n"
                . "Metode Pembayaran: " . strtoupper($pesanan->metode_pembayaran) . "\n\n"
                . "Saya sudah melakukan pembayaran. Terima kasih.";
                @endphp

                <a href="https://wa.me/{{ $nomorAdmin }}?text={{ urlencode($pesan) }}"
                    target="_blank"
                    class="btn btn-success rounded-pill px-4 py-3">

                    <i class="bi bi-whatsapp"></i>
                    Konfirmasi Pembayaran via WhatsApp
                </a>
            </div>


        </div>
    </div>
</div>
@endsection