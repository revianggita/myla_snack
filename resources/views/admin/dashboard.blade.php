@extends('layouts.admin')

@section('title', 'Dashboard Admin - Myla Snack')

@section('content')
    <!-- HEADER DASHBOARD -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-muted mb-0">
                Selamat datang di panel pengelolaan Myla Snack.
            </p>
        </div>

        <div class="bg-white rounded-3 px-3 py-2 shadow-sm">
            <i class="bi bi-calendar3 me-2" style="color:#bd7657;"></i>
            <span class="small fw-medium">{{ date('d/m/Y') }}</span>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <!-- PRODUK -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Total Produk</p>
                        <h2 class="fw-bold mb-0">{{ $jumlahProduk }}</h2>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:#f5e7dc;color:#a66a48;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>

                <a href="{{ route('admin.produk.index') }}"
                    class="small text-decoration-none mt-3 d-inline-block"
                    style="color:#bd7657;">
                    Kelola produk <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- PELANGGAN -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Total Pelanggan</p>
                        <h2 class="fw-bold mb-0">{{ $jumlahPelanggan }}</h2>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:#e6eee5;color:#5e8060;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>

                <span class="small text-muted mt-3 d-inline-block">
                    Data pelanggan terdaftar
                </span>
            </div>
        </div>

        <!-- PESANAN -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Total Pesanan</p>
                        <h2 class="fw-bold mb-0">{{ $jumlahPesanan }}</h2>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:#e7eafa;color:#6576ae;">
                        <i class="bi bi-bag-check fs-4"></i>
                    </div>
                </div>

                <span class="small text-muted mt-3 d-inline-block">
                    Seluruh data pesanan
                </span>
            </div>
        </div>

        <!-- PENGADUAN -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Total Pengaduan</p>
                        <h2 class="fw-bold mb-0">{{ $jumlahPengaduan }}</h2>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:#f8e6e4;color:#bd6b62;">
                        <i class="bi bi-chat-left-text fs-4"></i>
                    </div>
                </div>

                <span class="small text-muted mt-3 d-inline-block">
                    Data pengaduan pelanggan
                </span>
            </div>
        </div>

    </div>

    <!-- INFORMASI PENGELOLAAN -->
    <div class="admin-card p-4 mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                style="width:48px;height:48px;background:#f5e7dc;color:#a66a48;">
                <i class="bi bi-shop fs-4"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1">Pengelolaan Myla Snack</h5>
                <small class="text-muted">Ringkasan sistem administrasi</small>
            </div>
        </div>

        <p class="text-muted mb-0">
            Dashboard ini digunakan untuk membantu admin mengelola produk,
            kategori, pelanggan, pesanan, dan pengaduan Myla Snack.
            Gunakan menu navigasi di sebelah kiri untuk mengakses setiap fitur.
        </p>
    </div>

    <!-- AKSES CEPAT -->
    <h5 class="fw-bold mb-3">Akses Cepat</h5>

    <div class="row g-3">

        <div class="col-12 col-md-6">
            <a href="{{ route('admin.produk.index') }}"
                class="admin-card p-3 d-flex align-items-center gap-3 text-decoration-none h-100">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                    style="width:45px;height:45px;background:#f5e7dc;color:#a66a48;">
                    <i class="bi bi-box-seam fs-5"></i>
                </div>
                <div>
                    <div class="fw-semibold text-dark">Kelola Produk</div>
                    <small class="text-muted">Tambah, ubah, dan hapus produk</small>
                </div>
                <i class="bi bi-chevron-right ms-auto text-muted"></i>
            </a>
        </div>

        <div class="col-12 col-md-6">
            <a href="{{ route('admin.kategori.index') }}"
                class="admin-card p-3 d-flex align-items-center gap-3 text-decoration-none h-100">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                    style="width:45px;height:45px;background:#f5e7dc;color:#a66a48;">
                    <i class="bi bi-tags fs-5"></i>
                </div>
                <div>
                    <div class="fw-semibold text-dark">Kelola Kategori</div>
                    <small class="text-muted">Atur kategori produk Myla Snack</small>
                </div>
                <i class="bi bi-chevron-right ms-auto text-muted"></i>
            </a>
        </div>

    </div>

@endsection
