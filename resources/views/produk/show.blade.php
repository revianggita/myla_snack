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

                @if(auth()->check() && auth()->user()->role === 'customer')

                <form action="{{ route('pelanggan.keranjang.tambah', $produk->id) }}"
                    method="POST"
                    class="mt-4">
                    @csrf

                    <input type="hidden" name="jumlah" value="1">

                    <button type="submit" class="btn btn-main">
                        Pesan Sekarang
                    </button>
                </form>

                @elseif(auth()->check() && auth()->user()->role === 'admin')

                <div class="alert alert-info mt-3">
                    Login sebagai admin. Gunakan akun pelanggan untuk memesan.
                </div>

                @else

                <a href="{{ route('login') }}" class="btn btn-main mt-3">
                    Login untuk Memesan
                </a>

                @endif

            </div>

        </div>
    </div>
</section>

@endsection