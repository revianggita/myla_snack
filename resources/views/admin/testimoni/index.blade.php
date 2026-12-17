@extends('layouts.admin')

@section('title', 'Manajemen Testimoni - Myla Snack')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Testimoni</h3>
            <p class="text-muted mb-0">
                Kelola ulasan dan pengalaman pelanggan Myla Snack.
            </p>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Testimoni</p>
                            <h3 class="fw-bold mb-0">
                                {{ $testimoni->count() }}
                            </h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-chat-left-text fs-3 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Menunggu Persetujuan</p>
                            <h3 class="fw-bold mb-0">
                                {{ $testimoni->where('status', 'menunggu')->count() }}
                            </h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-clock-history fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Disetujui</p>
                            <h3 class="fw-bold mb-0">
                                {{ $testimoni->where('status', 'disetujui')->count() }}
                            </h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger rounded-3">
        {{ $errors->first() }}
    </div>
    @endif

    {{-- Tabel Testimoni --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1">Daftar Testimoni Pelanggan</h5>
            <p class="text-muted small mb-0">
                Berikut merupakan seluruh ulasan yang dikirim pelanggan.
            </p>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Pelanggan</th>
                            <th>Pesanan</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($testimoni as $item)

                        <tr>
                            <td class="ps-4">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->pelanggan->nama ?? '-' }}
                                </div>
                            </td>

                            <td>
                                #{{ $item->pesanan_id }}
                            </td>

                            <td>
                                <span class="text-warning">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                </span>
                            </td>

                            <td style="min-width: 200px;">
                                {{ \Illuminate\Support\Str::limit($item->komentar, 70) }}
                            </td>

                            <td>
                                {{ $item->tanggal_testimoni
                                    ? $item->tanggal_testimoni->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if ($item->status == 'menunggu')
                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>
                                @elseif ($item->status == 'disetujui')
                                <span class="badge bg-success">
                                    Disetujui
                                </span>
                                @elseif ($item->status == 'ditolak')
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                                @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst($item->status) }}
                                </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status == 'menunggu')

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- Tombol Setujui --}}
                                    <form action="{{ route('admin.testimoni.update', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menyetujui testimoni ini?')">

                                        @csrf
                                        @method('PUT')

                                        <input type="hidden" name="status" value="disetujui">

                                        <button type="submit"
                                            class="btn btn-sm btn-success rounded-3">
                                            <i class="bi bi-check-lg"></i>
                                            Setujui
                                        </button>
                                    </form>

                                    {{-- Tombol Tolak --}}
                                    <form action="{{ route('admin.testimoni.update', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menolak testimoni ini?')">

                                        @csrf
                                        @method('PUT')

                                        <input type="hidden" name="status" value="ditolak">

                                        <button type="submit"
                                            class="btn btn-sm btn-danger rounded-3">
                                            <i class="bi bi-x-lg"></i>
                                            Tolak
                                        </button>
                                    </form>

                                </div>

                                @else
                                <span class="text-muted small">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-chat-square-text fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada testimoni dari pelanggan.
                                </p>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection