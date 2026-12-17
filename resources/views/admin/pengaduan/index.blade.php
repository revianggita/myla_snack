@extends('layouts.admin')

@section('title', 'Pengaduan Pelanggan - Myla Snack')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #68452f;">
                Pengaduan Pelanggan
            </h2>
            <p class="text-muted mb-0">
                Kelola keluhan dan tanggapan pelanggan Myla Snack.
            </p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan seluruh pengaduan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Pengaduan</p>
                    <h3 class="fw-bold mb-0" style="color: #68452f;">
                        {{ $totalPengaduan }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Pengaduan Baru</p>
                    <h3 class="fw-bold mb-0 text-warning">
                        {{ $pengaduanBaru }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Pengaduan Selesai</p>
                    <h3 class="fw-bold mb-0 text-success">
                        {{ $pengaduanSelesai }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Pengaduan --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3" style="color: #68452f;">
                Daftar Pengaduan Masuk
            </h5>

            {{-- Pencarian dan Filter --}}
            <form action="{{ route('admin.pengaduan.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="cari"
                               class="form-control border-start-0"
                               placeholder="Cari nama pelanggan atau subjek..."
                               value="{{ request('cari') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="baru"
                            {{ request('status') == 'baru' ? 'selected' : '' }}>
                            Baru
                        </option>
                        <option value="diproses"
                            {{ request('status') == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="selesai"
                            {{ request('status') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit"
                            class="btn text-white rounded-3"
                            style="background-color: #68452f;">
                        <i class="bi bi-funnel me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.pengaduan.index') }}"
                       class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </form>

            {{-- Informasi hasil pencarian --}}
            @if(request('cari') || request('status'))
                <div class="mb-3 text-muted small">
                    Menampilkan hasil berdasarkan:

                    @if(request('cari'))
                        <strong>"{{ request('cari') }}"</strong>
                    @endif

                    @if(request('status'))
                        <strong>
                            Status {{ ucfirst(request('status')) }}
                        </strong>
                    @endif
                </div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Pelanggan</th>
                            <th>Subjek</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengaduan as $item)
                            <tr>
                                <td>
                                    {{ $pengaduan->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->pelanggan->nama ?? 'Pelanggan tidak ditemukan' }}
                                    </span>
                                </td>

                                <td>{{ $item->subjek }}</td>

                                <td>
                                    {{ $item->tanggal_pengaduan
                                        ? $item->tanggal_pengaduan->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($item->status_pengaduan == 'baru')
                                        <span class="badge bg-warning text-dark">
                                            Baru
                                        </span>
                                    @elseif($item->status_pengaduan == 'diproses')
                                        <span class="badge bg-info text-dark">
                                            Diproses
                                        </span>
                                    @elseif($item->status_pengaduan == 'selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($item->status_pengaduan) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.pengaduan.show', $item->id) }}"
                                       class="btn btn-sm rounded-3 text-white"
                                       style="background-color: #68452f;">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-search fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        @if(request('cari') || request('status'))
                                            Pengaduan yang sesuai tidak ditemukan.
                                        @else
                                            Belum ada pengaduan dari pelanggan.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            @if($pengaduan->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

                    <small class="text-muted">
                        Menampilkan {{ $pengaduan->firstItem() }}
                        sampai {{ $pengaduan->lastItem() }}
                        dari {{ $pengaduan->total() }} pengaduan.
                    </small>

                    {{ $pengaduan->links() }}

                </div>
            @endif

        </div>
    </div>

</div>

@endsection