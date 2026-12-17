@extends('layouts.admin')

@section('title', 'Detail Pengaduan - Myla Snack')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('admin.pengaduan.index') }}"
            class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pengaduan
        </a>

        <h2 class="fw-bold mt-3 mb-1" style="color: #68452f;">
            Detail Pengaduan
        </h2>

        <p class="text-muted mb-0">
            Periksa keluhan dan berikan tanggapan kepada pelanggan.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="alert alert-success rounded-3">
        {{ session('success') }}
    </div>
    @endif

    <div class="row g-4">

        {{-- Informasi Pengaduan --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4" style="color: #68452f;">
                        Informasi Pengaduan
                    </h5>

                    <div class="mb-3">
                        <label class="text-muted small">Nama Pelanggan</label>
                        <p class="fw-semibold mb-0">
                            {{ $pengaduan->pelanggan->nama ?? 'Pelanggan tidak ditemukan' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Subjek</label>
                        <p class="fw-semibold mb-0">
                            {{ $pengaduan->subjek }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Tanggal Pengaduan</label>
                        <p class="mb-0">
                            {{ $pengaduan->tanggal_pengaduan
                                ? $pengaduan->tanggal_pengaduan->format('d F Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Status Saat Ini</label>
                        <div>
                            @if($pengaduan->status_pengaduan == 'baru')
                            <span class="badge bg-warning text-dark">Baru</span>
                            @elseif($pengaduan->status_pengaduan == 'diproses')
                            <span class="badge bg-info text-dark">Diproses</span>
                            @elseif($pengaduan->status_pengaduan == 'selesai')
                            <span class="badge bg-success">Selesai</span>
                            @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($pengaduan->status_pengaduan) }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3" style="color: #68452f;">
                        Isi Pengaduan
                    </h6>

                    <div class="p-3 rounded-3"
                        style="background-color: #fffaf2; white-space: pre-line;">
                        {{ $pengaduan->pesan }}
                    </div>

                </div>
            </div>
        </div>

        {{-- Form Tanggapan --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4" style="color: #68452f;">
                        Tanggapan Admin
                    </h5>

                    <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}"
                        method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Tanggapan
                            </label>

                            <textarea name="tanggapan_admin"
                                rows="6"
                                class="form-control rounded-3 @error('tanggapan_admin') is-invalid @enderror"
                                placeholder="Tuliskan tanggapan untuk pelanggan..."
                                required>{{ old('tanggapan_admin', $pengaduan->tanggapan_admin) }}</textarea>

                            @error('tanggapan_admin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Ubah Status Pengaduan
                            </label>

                            <select name="status_pengaduan"
                                class="form-select rounded-3 @error('status_pengaduan') is-invalid @enderror"
                                required>

                                <option value="baru"
                                    {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'baru' ? 'selected' : '' }}>
                                    Baru
                                </option>

                                <option value="diproses"
                                    {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="selesai"
                                    {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>

                            @error('status_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit"
                            class="btn text-white rounded-3 w-100 py-2"
                            style="background-color: #68452f;">
                            <i class="bi bi-send me-1"></i>
                            Simpan Tanggapan
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection