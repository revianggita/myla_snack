@extends('layouts.app')

@section('title', 'Keranjang Belanja - Myla Snack')

@section('content')
<section class="py-5">
    <div class="container">

        <h2 class="section-title mb-4">Keranjang Belanja</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(empty($keranjang))
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <h5>Keranjang masih kosong</h5>
                <p class="text-secondary">
                    Yuk, pilih produk favoritmu dari Myla Snack.
                </p>
                <a href="{{ route('produk.index') }}" class="btn btn-main">
                    Lihat Produk
                </a>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    @foreach($keranjang as $id => $item)
                        <div class="row align-items-center border-bottom py-3">

                            <div class="col-md-5">
                                <h6>{{ $item['nama_produk'] }}</h6>
                                <p class="text-secondary mb-0">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="col-md-3">
                                <form action="{{ route('pelanggan.keranjang.update', $id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="input-group">
                                        <input type="number"
                                               name="jumlah"
                                               value="{{ $item['jumlah'] }}"
                                               min="1"
                                               class="form-control">

                                        <button class="btn btn-outline-secondary">
                                            Ubah
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-md-3">
                                <strong>
                                    Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="col-md-1">
                                <form action="{{ route('pelanggan.keranjang.hapus', $id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Hapus produk ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach

                    <div class="text-end mt-4">
                        <h5>
                            Total:
                            <span style="color:#bd7657;">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </h5>

                        <a href="{{ route('produk.index') }}"
                           class="btn btn-outline-secondary mt-3">
                            Tambah Produk
                        </a>

                        <a href="{{ route('pelanggan.checkout.index') }}"
                           class="btn btn-main mt-3">
                            Lanjut Checkout
                        </a>
                    </div>

                </div>
            </div>
        @endif

    </div>
</section>
@endsection
