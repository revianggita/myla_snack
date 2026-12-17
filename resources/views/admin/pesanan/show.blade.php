@extends('layouts.admin')

@section('title', 'Detail Pesanan - Myla Snack')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #68452f;">
                Detail Pesanan
            </h3>
            <p class="text-muted mb-0">
                Informasi lengkap pesanan pelanggan Myla Snack.
            </p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}"
            class="btn btn-outline-secondary mt-2">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Informasi Pesanan --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold" style="color: #68452f;">
                        <i class="bi bi-receipt me-2"></i>
                        Informasi Pesanan
                    </h5>
                </div>

                <div class="card-body px-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Kode Pesanan</small>
                            <p class="fw-semibold mb-0">
                                {{ $pesanan->kode_pesanan }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Pesan</small>
                            <p class="fw-semibold mb-0">
                                {{ $pesanan->tanggal_pesan
                                    ? \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d F Y H:i')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Pengambilan</small>
                            <p class="fw-semibold mb-0">
                                {{ $pesanan->tanggal_pengambilan
                                    ? \Carbon\Carbon::parse($pesanan->tanggal_pengambilan)->format('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Waktu Pengambilan</small>
                            <p class="fw-semibold mb-0">
                                {{ $pesanan->waktu_pengambilan ?? '-' }}
                            </p>
                        </div>

                        <div class="col-md-12">
                            <small class="text-muted">Catatan Pesanan</small>
                            <p class="mb-0">
                                {{ $pesanan->catatan ?: 'Tidak ada catatan.' }}
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Informasi Pelanggan --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold" style="color: #68452f;">
                        <i class="bi bi-person me-2"></i>
                        Informasi Pelanggan
                    </h5>
                </div>

                <div class="card-body px-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Nama Pelanggan</small>
                            <p class="fw-semibold mb-0">
                                {{ $pesanan->pelanggan->nama ?? '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Nomor Telepon</small>
                            <p class="fw-semibold mb-0">
                                {{ $pesanan->pelanggan->no_telepon ?? '-' }}
                            </p>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Alamat</small>
                            <p class="mb-0">
                                {{ $pesanan->pelanggan->alamat ?? '-' }}
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Rincian Produk --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold" style="color: #68452f;">
                        <i class="bi bi-basket me-2"></i>
                        Rincian Produk
                    </h5>
                </div>

                <div class="card-body px-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead style="background: #fffaf2;">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pesanan->detailPesanan as $detail)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">
                                                {{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}
                                            </span>
                                        </td>

                                        <td>
                                            Rp{{ number_format((float) $detail->harga, 0, ',', '.') }}
                                        </td>

                                        <td>{{ $detail->jumlah }}</td>

                                        <td class="text-end fw-semibold">
                                            Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Belum ada rincian produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end border-top pt-3">
                        <small class="text-muted">Total Pesanan</small>
                        <h4 class="fw-bold" style="color: #bd7657;">
                            Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sidebar Pembayaran dan Status --}}
        <div class="col-lg-4">

            {{-- Informasi Pembayaran --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold" style="color: #68452f;">
                        <i class="bi bi-wallet2 me-2"></i>
                        Informasi Pembayaran
                    </h5>
                </div>

                <div class="card-body px-4">

                    <div class="mb-3">
                        <small class="text-muted">Metode Pembayaran</small>
                        <p class="fw-semibold mb-0">
                            {{ strtoupper($pesanan->metode_pembayaran ?? '-') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Total Pesanan</small>
                        <p class="fw-semibold mb-0">
                            Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">DP Dibayarkan</small>
                        <p class="fw-semibold mb-0">
                            Rp{{ number_format((float) $pesanan->dp, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Sisa Pembayaran</small>
                        <p class="fw-semibold mb-0">
                            Rp{{ number_format((float) $pesanan->sisa_pembayaran, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="border-top pt-3">
                        <small class="text-muted">Status Pembayaran</small>
                        <div class="mt-1">
                            @if($pesanan->status_pembayaran == 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($pesanan->status_pembayaran == 'dp')
                                <span class="badge bg-warning text-dark">DP</span>
                            @else
                                <span class="badge bg-danger">Belum Dibayar</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- Perbarui Status --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold" style="color: #68452f;">
                        <i class="bi bi-pencil-square me-2"></i>
                        Perbarui Pesanan
                    </h5>
                </div>

                <div class="card-body px-4">

                    <form action="{{ route('admin.pesanan.update', $pesanan->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Status Pembayaran
                            </label>

                            <select name="status_pembayaran"
                                class="form-select"
                                required>

                                <option value="belum_bayar"
                                    {{ $pesanan->status_pembayaran == 'belum_bayar' ? 'selected' : '' }}>
                                    Belum Dibayar
                                </option>

                                <option value="dp"
                                    {{ $pesanan->status_pembayaran == 'dp' ? 'selected' : '' }}>
                                    DP
                                </option>

                                <option value="lunas"
                                    {{ $pesanan->status_pembayaran == 'lunas' ? 'selected' : '' }}>
                                    Lunas
                                </option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Status Pesanan
                            </label>

                            <select name="status_pesanan"
                                class="form-select"
                                required>

                                <option value="menunggu"
                                    {{ $pesanan->status_pesanan == 'menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="diproses"
                                    {{ $pesanan->status_pesanan == 'diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="siap_diambil"
                                    {{ $pesanan->status_pesanan == 'siap_diambil' ? 'selected' : '' }}>
                                    Siap Diambil
                                </option>

                                <option value="selesai"
                                    {{ $pesanan->status_pesanan == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                                <option value="dibatalkan"
                                    {{ $pesanan->status_pesanan == 'dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>

                            </select>
                        </div>

                        <div class="alert alert-warning small">
                            <i class="bi bi-info-circle me-1"></i>
                            Pastikan pembayaran sudah diperiksa sebelum memilih status Lunas.
                        </div>

                        <button type="submit"
                            class="btn w-100 text-white"
                            style="background: #68452f;">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>

            {{-- Informasi Voucher --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold" style="color: #68452f;">
                        <i class="bi bi-ticket-perforated me-2"></i>
                        Voucher Pelanggan
                    </h5>
                </div>

                <div class="card-body px-4">

                    @if($pesanan->voucherDiperoleh)
                        <div class="alert alert-success mb-0">
                            <strong>Voucher telah diterbitkan!</strong>

                            <p class="mb-1 mt-2">
                                Kode:
                                <strong>{{ $pesanan->voucherDiperoleh->kode_voucher }}</strong>
                            </p>

                            <p class="mb-1">
                                Diskon:
                                Rp{{ number_format((float) $pesanan->voucherDiperoleh->nominal_diskon, 0, ',', '.') }}
                            </p>

                            <p class="mb-0">
                                Status:
                                {{ ucfirst($pesanan->voucherDiperoleh->status) }}
                            </p>
                        </div>
                    @else
                        <p class="text-muted small mb-0">
                            Voucher Rp50.000 akan diterbitkan otomatis setelah pembayaran lunas untuk pesanan minimal Rp500.000 yang tidak dibatalkan.
                        </p>
                    @endif

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
