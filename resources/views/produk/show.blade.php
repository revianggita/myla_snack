@extends('layouts.app')

@section('title', $produk->nama_produk . ' - Myla Snack')

@section('content')

<section class="py-5">
    <div class="container">

        <a href="{{ route('produk.index') }}"
           class="text-decoration-none"
           style="color:#bd7657;">
            ← Kembali ke Produk
        </a>

        <div class="row g-5 mt-3 align-items-center">

            <div class="col-md-6">

                @if($produk->foto)
                    <img src="{{ asset('storage/'.$produk->foto) }}"
                         class="img-fluid rounded-4 shadow-sm"
                         style="width:100%;height:400px;object-fit:cover;"
                         alt="{{ $produk->nama_produk }}">
                @else
                    <div class="rounded-4 d-flex justify-content-center align-items-center"
                         style="height:400px;background:#f3e8da;font-size:100px;">
                        🍰
                    </div>
                @endif

            </div>

            <div class="col-md-6">

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#ead8c5;color:#68452f;">
                    {{ $produk->kategori }}
                </span>

                <h1 class="section-title mt-3">
                    {{ $produk->nama_produk }}
                </h1>

                <h3 class="my-4" style="color:#bd7657;">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </h3>

                <p class="text-secondary">
                    {{ $produk->deskripsi ?? 'Informasi produk Myla Snack.' }}
                </p>

                <p>
                    Status:
                    <span class="text-success fw-semibold">
                        {{ ucfirst($produk->status) }}
                    </span>
                </p>

                <a href="{{ route('login') }}"
                   class="btn btn-main mt-3">
                    Login untuk Memesan
                </a>

            </div>

        </div>
    </div>
</section>

@endsection
