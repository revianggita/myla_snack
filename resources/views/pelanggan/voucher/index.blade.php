@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Voucher Saya</h2>
        <p class="text-muted">
            Kumpulan voucher diskon yang kamu dapatkan dari Myla Snack.
        </p>
    </div>

    <div class="row g-4">

        @forelse($voucher as $item)

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning text-dark">
                                Myla Snack
                            </span>

                            @if($item->status === 'tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($item->status === 'digunakan')
                                <span class="badge bg-secondary">Digunakan</span>
                            @else
                                <span class="badge bg-danger">Kedaluwarsa</span>
                            @endif
                        </div>

                        <h3 class="fw-bold text-success">
                            Rp{{ number_format($item->nominal_diskon, 0, ',', '.') }}
                        </h3>

                        <p class="text-muted mb-2">
                            Potongan harga voucher
                        </p>

                        <div class="border rounded-3 p-3 my-3">
                            <small class="text-muted">Kode Voucher</small>
                            <h5 class="fw-bold mb-0">
                                {{ $item->kode_voucher }}
                            </h5>
                        </div>

                        <p class="small mb-1">
                            Minimal belanja:
                            <strong>
                                Rp{{ number_format($item->minimal_belanja, 0, ',', '.') }}
                            </strong>
                        </p>

                        <p class="small text-muted mb-0">
                            @if($item->tanggal_kedaluwarsa)
                                Berlaku sampai:
                                {{ $item->tanggal_kedaluwarsa->format('d-m-Y') }}
                            @else
                                Tidak ada batas kedaluwarsa yang ditentukan.
                            @endif
                        </p>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <h5 class="fw-bold">Belum Ada Voucher</h5>
                        <p class="text-muted mb-3">
                            Selesaikan pesanan dengan minimal belanja
                            Rp500.000 untuk mendapatkan voucher diskon
                            Rp50.000.
                        </p>

                        <a href="{{ route('produk.index') }}"
                           class="btn btn-dark rounded-pill px-4">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>

        @endforelse

    </div>
</div>
@endsection
