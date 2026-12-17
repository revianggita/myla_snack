@extends('layouts.app')

@section('title', 'Riwayat Pengaduan - Myla Snack')

@section('content')
<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #68452f;">
                Riwayat Pengaduan
            </h2>
            <p class="text-muted mb-0">
                Pantau pengaduan dan tanggapan dari Myla Snack.
            </p>
        </div>

        <a href="{{ route('pelanggan.pengaduan.create') }}"
           class="btn text-white rounded-3 px-4"
           style="background-color: #68452f;">
            <i class="bi bi-plus-circle me-1"></i>
            Buat Pengaduan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>
    @endif

    @forelse($pengaduan as $item)
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <h5 class="fw-bold mb-0" style="color: #68452f;">
                        {{ $item->subjek }}
                    </h5>

                    @if($item->status_pengaduan == 'baru')
                        <span class="badge bg-warning text-dark">Baru</span>
                    @elseif($item->status_pengaduan == 'diproses')
                        <span class="badge bg-info text-dark">Diproses</span>
                    @elseif($item->status_pengaduan == 'selesai')
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-secondary">
                            {{ ucfirst($item->status_pengaduan) }}
                        </span>
                    @endif
                </div>

                <p class="text-muted small mb-2">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $item->tanggal_pengaduan?->format('d-m-Y H:i') }}
                </p>

                <p class="mb-3">{{ $item->pesan }}</p>

                <hr>

                <h6 class="fw-semibold" style="color: #68452f;">
                    Tanggapan Admin
                </h6>

                @if($item->tanggapan_admin)
                    <div class="p-3 rounded-3" style="background-color: #fffaf2;">
                        {{ $item->tanggapan_admin }}
                    </div>
                @else
                    <p class="text-muted small mb-0">
                        Belum ada tanggapan dari admin.
                    </p>
                @endif

            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-chat-square-text fs-1"
                   style="color: #bd7657;"></i>

                <h5 class="fw-bold mt-3" style="color: #68452f;">
                    Belum Ada Pengaduan
                </h5>

                <p class="text-muted">
                    Anda belum pernah mengirimkan pengaduan.
                </p>

                <a href="{{ route('pelanggan.pengaduan.create') }}"
                   class="btn text-white rounded-3 px-4"
                   style="background-color: #68452f;">
                    Buat Pengaduan Pertama
                </a>
            </div>
        </div>
    @endforelse

</div>
@endsection
