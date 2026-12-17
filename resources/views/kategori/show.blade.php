@extends('layouts.app')

@section('title', $kategori->nama_kategori . ' - Myla Snack')

@section('content')

{{-- Informasi Kategori --}}
<section class="py-5" style="background:#f3e8da;">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('home') }}"
               class="text-decoration-none"
               style="color:#bd7657;">
                Beranda
            </a>

            <span class="text-muted"> / Kategori / </span>

            <span style="color:#68452f;">
                {{ $kategori->nama_kategori }}
            </span>
        </div>

        <div class="row align-items-center g-4">

            <div class="col-lg-6">
                @if($kategori->foto)
                    <img src="{{ asset('storage/' . $kategori->foto) }}"
                         alt="{{ $kategori->nama_kategori }}"
                         class="img-fluid rounded-4 shadow"
                         style="width:100%; height:350px; object-fit:cover;">
                @else
                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="height:350px; background:#ead8c5;">
                        <i class="bi bi-image fs-1"
                           style="color:#bd7657;"></i>
                    </div>
                @endif
            </div>

            <div class="col-lg-6">

                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background:#ead8c5; color:#68452f;">
                    Kategori Produk
                </span>

                <h1 class="fw-bold mb-3"
                    style="color:#68452f;">
                    {{ $kategori->nama_kategori }}
                </h1>

                <p class="text-secondary mb-4">
                    {{ $kategori->deskripsi ?: 'Temukan berbagai pilihan produk dari kategori ' . $kategori->nama_kategori . ' di Myla Snack.' }}
                </p>

                <p class="text-secondary">
                    <i class="bi bi-basket me-2"
                       style="color:#bd7657;"></i>
                    {{ $produk->count() }} Produk tersedia
                </p>

                <a href="{{ route('produk.index') }}"
                   class="btn btn-main">
                    Lihat Semua Produk
                </a>

            </div>

        </div>
    </div>
</section>

{{-- Daftar Produk --}}
<section class="py-5">
    <div class="container">

        <div class="mb-4">
            <h2 class="section-title">
                Produk {{ $kategori->nama_kategori }}
            </h2>

            <p class="text-secondary">
                Pilihan produk yang tersedia dalam kategori ini.
            </p>
        </div>

        <div class="row g-4">

            @forelse($produk as $item)

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                 class="card-img-top"
                                 alt="{{ $item->nama_produk }}"
                                 style="height:200px; object-fit:cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                 style="height:200px; background:#f3e8da;">
                                <i class="bi bi-image fs-1"
                                   style="color:#bd7657;"></i>
                            </div>
                        @endif

                        <div class="card-body">

                            <h5 class="fw-bold">
                                {{ $item->nama_produk }}
                            </h5>

                            <p style="color:#bd7657; font-weight:600;">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>

                            <a href="{{ route('produk.show', $item->id) }}"
                               class="btn btn-main w-100">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <i class="bi bi-basket fs-1"
                       style="color:#bd7657;"></i>

                    <h5 class="mt-3">
                        Belum Ada Produk
                    </h5>

                    <p class="text-secondary">
                        Belum ada produk aktif dalam kategori ini.
                    </p>

                    <a href="{{ route('produk.index') }}"
                       class="btn btn-main">
                        Kembali ke Katalog
                    </a>
                </div>

            @endforelse

        </div>
    </div>
</section>

@endsection
