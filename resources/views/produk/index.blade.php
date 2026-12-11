@extends('layouts.app')

@section('title', 'Daftar Produk - Myla Snack')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="section-title">Produk Myla Snack</h1>
            <p class="text-secondary">
                Temukan sajian favorit untuk berbagai kebutuhan Anda.
            </p>
        </div>

        <div class="row g-4">

            @forelse($produk as $item)
                <div class="col-md-6 col-lg-3">

                    <div class="card border-0 shadow-sm rounded-4 h-100">

                        @if($item->foto)
                            <img src="{{ asset('storage/'.$item->foto) }}"
                                 class="card-img-top rounded-top-4"
                                 style="height:210px;object-fit:cover;"
                                 alt="{{ $item->nama_produk }}">
                        @else
                            <div class="d-flex justify-content-center align-items-center rounded-top-4"
                                 style="height:210px;background:#f3e8da;font-size:65px;">
                                🍰
                            </div>
                        @endif

                        <div class="card-body">
                            <small class="text-secondary">
                                {{ $item->kategori }}
                            </small>

                            <h5 class="fw-bold mt-2">
                                {{ $item->nama_produk }}
                            </h5>

                            <p class="text-secondary small">
                                {{ Str::limit($item->deskripsi, 80) }}
                            </p>

                            <h6 style="color:#bd7657;">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </h6>

                            <a href="{{ route('produk.show', $item->id) }}"
                               class="btn btn-main w-100 mt-2">
                                Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>

            @empty
                <div class="col-12 text-center py-5">
                    <h5>Belum ada produk tersedia.</h5>
                    <p class="text-secondary">
                        Silakan kunjungi kembali halaman ini.
                    </p>
                </div>
            @endforelse

        </div>
    </div>
</section>

@endsection
