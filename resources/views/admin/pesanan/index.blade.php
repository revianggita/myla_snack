@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Myla Snack')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #68452f;">
                Kelola Pesanan
            </h3>
            <p class="text-muted mb-0">
                Pantau dan kelola seluruh pesanan pelanggan Myla Snack.
            </p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3"
                        style="background: #f5e8dc; color: #68452f;">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Pesanan</p>
                        <h4 class="fw-bold mb-0" style="color: #68452f;">
                            {{ $jumlahPesanan }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3"
                        style="background: #fff1dc; color: #b7791f;">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Belum Dibayar</p>
                        <h4 class="fw-bold mb-0 text-warning">
                            {{ $pesananBelumBayar }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3"
                        style="background: #e4f2e8; color: #388653;">
                        <i class="bi bi-check-circle fs-3"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Pembayaran Lunas</p>
                        <h4 class="fw-bold mb-0 text-success">
                            {{ $pesananLunas }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar Pesanan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0" style="color: #68452f;">
                <i class="bi bi-list-ul me-2"></i>
                Daftar Pesanan
            </h5>
        </div>

        <div class="card-body px-4">

            {{-- Pencarian dan Filter --}}
            <form action="{{ route('admin.pesanan.index') }}"
                method="GET"
                class="row g-2 mb-4">

                <div class="col-lg-4">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kode atau nama pelanggan..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-lg-3">
                    <select name="pembayaran" class="form-select">
                        <option value="">Semua Pembayaran</option>
                        <option value="belum_bayar"
                            {{ request('pembayaran') == 'belum_bayar' ? 'selected' : '' }}>
                            Belum Dibayar
                        </option>
                        <option value="dp"
                            {{ request('pembayaran') == 'dp' ? 'selected' : '' }}>
                            DP
                        </option>
                        <option value="lunas"
                            {{ request('pembayaran') == 'lunas' ? 'selected' : '' }}>
                            Lunas
                        </option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status Pesanan</option>
                        <option value="menunggu"
                            {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="diproses"
                            {{ request('status') == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="siap_diambil"
                            {{ request('status') == 'siap_diambil' ? 'selected' : '' }}>
                            Siap Diambil
                        </option>
                        <option value="selesai"
                            {{ request('status') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="dibatalkan"
                            {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit"
                        class="btn text-white flex-grow-1"
                        style="background: #68452f;">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.pesanan.index') }}"
                        class="btn btn-outline-secondary"
                        title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

            {{-- Tabel Pesanan --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead style="background: #fffaf2;">
                        <tr>
                            <th class="py-3">No.</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Pesan</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanan as $item)
                            <tr>
                                <td>
                                    {{ $pesanan->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold"
                                        style="color: #68452f;">
                                        {{ $item->kode_pesanan }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->pelanggan->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_pesan
                                        ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format((float) $item->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->status_pembayaran == 'lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($item->status_pembayaran == 'dp')
                                        <span class="badge bg-warning text-dark">DP</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar</span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $statusLabel = [
                                            'menunggu' => 'Menunggu',
                                            'diproses' => 'Diproses',
                                            'siap_diambil' => 'Siap Diambil',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan',
                                        ];

                                        $statusClass = [
                                            'menunggu' => 'bg-secondary',
                                            'diproses' => 'bg-primary',
                                            'siap_diambil' => 'bg-info text-dark',
                                            'selesai' => 'bg-success',
                                            'dibatalkan' => 'bg-danger',
                                        ];
                                    @endphp

                                    <span class="badge {{ $statusClass[$item->status_pesanan] ?? 'bg-secondary' }}">
                                        {{ $statusLabel[$item->status_pesanan] ?? $item->status_pesanan }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.pesanan.show', $item->id) }}"
                                        class="btn btn-sm text-white"
                                        style="background: #bd7657;">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada data pesanan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                <small class="text-muted mb-2">
                    Menampilkan {{ $pesanan->firstItem() ?? 0 }}
                    sampai {{ $pesanan->lastItem() ?? 0 }}
                    dari {{ $pesanan->total() }} pesanan
                </small>

                <div>
                    {{ $pesanan->links() }}
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
