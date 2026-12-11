@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard Admin</h2>
            <p class="text-muted">Selamat datang di pengelolaan Myla Snack.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger" type="submit">
                Logout
            </button>
        </form>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Produk</p>
                    <h2 class="fw-bold">{{ $jumlahProduk }}</h2>
                    <a href="#" class="text-decoration-none">
                        Kelola Produk
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pelanggan</p>
                    <h2 class="fw-bold">{{ $jumlahPelanggan }}</h2>
                    <span class="text-muted">Data pelanggan</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pesanan</p>
                    <h2 class="fw-bold">{{ $jumlahPesanan }}</h2>
                    <span class="text-muted">Data pesanan</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pengaduan</p>
                    <h2 class="fw-bold">{{ $jumlahPengaduan }}</h2>
                    <span class="text-muted">Data pengaduan</span>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold">Pengelolaan Myla Snack</h5>
            <p class="text-muted mb-0">
                Dashboard ini digunakan untuk memantau produk,
                pelanggan, pesanan, dan pengaduan Myla Snack.
            </p>
        </div>
    </div>

</div>
@endsection
