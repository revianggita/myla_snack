@extends('layouts.app')

@section('title', 'Testimoni Saya - Myla Snack')

@section('content')

<section class="py-5">
    <div class="container">

        {{-- Header --}}
        <div class="mb-4">
            <h2 class="section-title">Testimoni Saya</h2>
            <p class="text-muted">
                Bagikan pengalaman dan penilaianmu setelah menikmati produk Myla Snack.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Error Validasi --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Pesanan yang Bisa Diberi Testimoni --}}
        <div class="card border-0 shadow-sm rounded-4 mb-5">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-pencil-square me-2"></i>
                    Berikan Testimoni
                </h5>

                @forelse($pesanan as $item)

                    <div class="border rounded-4 p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    Pesanan #{{ $item->id }}
                                </h6>

                                <small class="text-muted">
                                    {{ $item->tanggal_pesan
                                        ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d F Y')
                                        : '-' }}
                                </small>
                            </div>

                            <span class="badge bg-success">
                                Selesai
                            </span>
                        </div>

                        <form action="{{ route('pelanggan.testimoni.store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="pesanan_id" value="{{ $item->id }}">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Berikan Rating
                                </label>

                                <select name="rating" class="form-select" required>
                                    <option value="">Pilih rating</option>
                                    <option value="5">★★★★★ - Sangat Puas</option>
                                    <option value="4">★★★★ - Puas</option>
                                    <option value="3">★★★ - Cukup</option>
                                    <option value="2">★★ - Kurang Puas</option>
                                    <option value="1">★ - Tidak Puas</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Komentar
                                </label>

                                <textarea
                                    name="komentar"
                                    class="form-control"
                                    rows="3"
                                    maxlength="2000"
                                    placeholder="Ceritakan pengalamanmu berbelanja di Myla Snack..."
                                    required></textarea>
                            </div>

                            <button type="submit" class="btn btn-main">
                                <i class="bi bi-send me-1"></i>
                                Kirim Testimoni
                            </button>

                        </form>

                    </div>

                @empty

                    <div class="text-center py-4">
                        <i class="bi bi-chat-heart fs-1 text-muted"></i>

                        <h6 class="fw-bold mt-3">
                            Belum Ada Pesanan untuk Diberi Testimoni
                        </h6>

                        <p class="text-muted mb-3">
                            Testimoni dapat diberikan setelah pesanan selesai.
                        </p>

                        <a href="{{ route('produk.index') }}" class="btn btn-main">
                            Lihat Produk
                        </a>
                    </div>

                @endforelse

            </div>
        </div>

        {{-- Riwayat Testimoni --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-chat-square-heart me-2"></i>
                    Riwayat Testimoni
                </h5>

                @forelse($testimoni as $item)

                    <div class="border-bottom pb-3 mb-3">

                        <div class="d-flex justify-content-between flex-wrap gap-2">

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Pesanan #{{ $item->pesanan_id }}
                                </h6>

                                <div class="text-warning mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </div>
                            </div>

                            <div>
                                @if($item->status == 'menunggu')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu Persetujuan
                                    </span>
                                @elseif($item->status == 'disetujui')
                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>
                                @elseif($item->status == 'ditolak')
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </div>

                        </div>

                        <p class="mb-2">
                            {{ $item->komentar }}
                        </p>

                        <small class="text-muted">
                            {{ $item->tanggal_testimoni
                                ? $item->tanggal_testimoni->format('d F Y')
                                : '-' }}
                        </small>

                    </div>

                @empty

                    <div class="text-center py-4">
                        <i class="bi bi-chat-left-text fs-1 text-muted"></i>

                        <p class="text-muted mt-3 mb-0">
                            Kamu belum pernah memberikan testimoni.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

    </div>
</section>

@endsection
