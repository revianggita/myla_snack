@extends('layouts.app')

@section('title', 'Notifikasi Saya - Myla Snack')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title fw-bold">Notifikasi Saya</h2>
            <p class="text-muted mb-0">
                Informasi terbaru mengenai pesanan dan pengaduan Anda.
            </p>
        </div>

        @if($notifikasi->where('sudah_dibaca', false)->count() > 0)
        <form action="{{ route('pelanggan.notifikasi.bacaSemua') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-check2-all me-1"></i>
                Tandai Semua Dibaca
            </button>
        </form>
        @endif
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @forelse($notifikasi as $item)
    <div class="card border-0 shadow-sm mb-3
    {{ $item->sudah_dibaca ? 'bg-white' : 'bg-warning-subtle' }}"
        style="border-radius: 15px;">

        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start">

                <div class="d-flex gap-3">
                    <div class="fs-3" style="color: #bd7657;">
                        <i class="bi bi-bell-fill"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $item->judul }}

                            @if(!$item->sudah_dibaca)
                            <span class="badge bg-danger ms-1">Baru</span>
                            @endif
                        </h6>

                        <p class="mb-2 text-muted">
                            {{ $item->pesan }}
                        </p>

                        <small class="text-secondary">
                            <i class="bi bi-clock me-1"></i>
                            {{ $item->tanggal_notifikasi
                                    ? $item->tanggal_notifikasi->format('d M Y, H:i')
                                    : '-' }}
                        </small>
                    </div>
                </div>

                @if(!$item->sudah_dibaca)
                <form action="{{ route('pelanggan.notifikasi.baca', $item->id) }}"
                    method="POST">
                    @csrf
                    <button type="submit"
                        class="btn btn-sm btn-outline-success">
                        Tandai Dibaca
                    </button>
                </form>
                @endif

            </div>
        </div>
    </div>

    @empty
    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
        <i class="bi bi-bell-slash display-3 text-secondary"></i>
        <h5 class="fw-bold mt-3">Belum Ada Notifikasi</h5>
        <p class="text-muted">
            Notifikasi terbaru akan muncul di halaman ini.
        </p>
    </div>
    @endforelse

    <div class="mt-4">
        {{ $notifikasi->links() }}
    </div>

    <a href="{{ route('home') }}" class="btn btn-main mt-3">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Beranda
    </a>

</div>
@endsection