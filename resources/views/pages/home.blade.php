@extends('layouts.app')

@section('title', 'Beranda - Myla Snack')

@section('content')

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="badge rounded-pill px-3 py-2 mb-3"
                    style="background:#ead8c5;color:#68452f;">
                    Selamat Datang di Myla Snack
                </span>

                <h1 class="display-4 fw-bold mb-4"
                    style="color:#68452f;">
                    Sajian Lezat untuk
                    <span style="color:#bd7657;">
                        Setiap Momen
                    </span>
                </h1>

                <p class="text-secondary mb-4">
                    Temukan berbagai pilihan jajanan pasar, snack box,
                    nasi box, rice bowl, dan katering untuk menemani
                    berbagai acara spesial Anda.
                </p>

                <a href="{{ route('produk.index') }}"
                    class="btn btn-main me-2">
                    Lihat Produk
                </a>

                <a href="#tentang"
                    class="btn btn-outline-secondary rounded-pill px-4">
                    Tentang Kami
                </a>
            </div>

            <div class="col-lg-6">
                <img
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIHZCxWqt3Y-6apTI25ZXxIZqJAoniLdXOvES_kxbxsg&s=10"
                    class="img-fluid rounded-4 shadow"
                    alt="Aneka makanan dan kue"
                    style="width:100%;height:380px;object-fit:cover;">
            </div>

        </div>
    </div>
</section>


<section class="py-5" style="background:#f3e8da;">
    <div class="container text-center">

        <h2 class="section-title mb-3">Kategori Produk</h2>

        <p class="text-secondary mb-5">
            Pilihan sajian untuk berbagai kebutuhan acara Anda.
        </p>

        <div class="row g-4">

            @forelse($kategori as $item)
            <div class="col-6 col-md-4 col-lg">

                <a href="{{ route('kategori.show', $item->id) }}"
                    class="text-decoration-none">

                    <div class="card border-0 rounded-4 h-100 shadow-sm overflow-hidden">

                        @if($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama_kategori }}"
                            class="w-100"
                            style="height:180px; object-fit:cover;">
                        @else
                        <div class="d-flex align-items-center justify-content-center"
                            style="height:180px; background:#fff1e5;">
                            <i class="bi bi-image fs-1"
                                style="color:#bd7657;"></i>
                        </div>
                        @endif

                        <div class="card-body py-3">
                            <h6 class="fw-semibold mb-2"
                                style="color:#68452f;">
                                {{ $item->nama_kategori }}
                            </h6>

                            <small class="text-secondary">
                                {{ $item->produk_count }} Produk
                            </small>
                        </div>

                    </div>
                </a>

            </div>
            @empty
            <div class="col-12">
                <p class="text-secondary">
                    Belum ada kategori produk yang tersedia.
                </p>
            </div>
            @endforelse

        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="section-title">Produk Kami</h2>
                <p class="text-secondary mb-0">
                    Pilihan produk Myla Snack.
                </p>
            </div>

            <a href="{{ route('produk.index') }}"
                class="text-decoration-none"
                style="color:#bd7657;">
                Lihat Semua →
            </a>
        </div>

        <div class="row g-4">

            @forelse($produk as $item)
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">

                    @if($item->foto)
                    <img src="{{ asset('storage/'.$item->foto) }}"
                        class="card-img-top rounded-top-4"
                        style="height:200px;object-fit:cover;"
                        alt="{{ $item->nama_produk }}">
                    @else
                    <div class="d-flex align-items-center justify-content-center rounded-top-4"
                        style="height:200px;background:#f3e8da;font-size:60px;">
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

                        <p style="color:#bd7657;font-weight:600;">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <a href="{{ route('produk.show', $item->id) }}"
                            class="btn btn-main w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div style="font-size:50px;">
                    <img src="https://i.pinimg.com/736x/97/c8/34/97c834f854ee2409fbca386751b3ab40.jpg"
                        alt="Produk Myla Snack"
                        style="width:20%; height:20%; object-fit:cover;">
                </div>
                <h5 class="mt-3">Produk segera hadir</h5>
                <p class="text-secondary">
                    Produk Myla Snack akan ditampilkan di sini.
                </p>
            </div>
            @endforelse

        </div>
    </div>
</section>

<section id="tentang" class="py-5" style="background:#f3e8da;">
    <div class="container text-center py-3">
        <h2 class="section-title mb-3">Tentang Myla Snack</h2>

        <p class="mx-auto text-secondary" style="max-width:750px;">
            Myla Snack merupakan usaha makanan yang menyediakan
            jajanan pasar, snack box, nasi box, rice bowl, dan katering.
            Kami hadir untuk membantu memenuhi kebutuhan sajian
            dalam berbagai kegiatan dan acara.
        </p>
    </div>
</section>


<section id="kontak" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Hubungi Kami</h2>
            <p class="text-muted">
                Kami siap membantu memenuhi kebutuhan snack dan katering Anda.
            </p>
        </div>

        <div class="row g-4">

            {{-- Alamat --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <i class="bi bi-geo-alt-fill fs-1"
                                style="color: #bd7657;"></i>
                        </div>
                        <h5 class="fw-bold">Alamat</h5>
                        <p class="text-muted mb-0">
                            Prambanan, Klampengan,
                            Sumberharjo
                        </p>
                    </div>
                </div>
            </div>

            {{-- WhatsApp --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <i class="bi bi-whatsapp fs-1 text-success"></i>
                        </div>
                        <h5 class="fw-bold">WhatsApp</h5>
                        <p class="text-muted">
                            Hubungi kami untuk pemesanan dan informasi produk.
                        </p>

                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Myla Snack, saya ingin bertanya mengenai produk dan pemesanan.') }}"
                            target="_blank"
                            class="btn btn-success rounded-pill px-4">
                            Hubungi WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            {{-- Jam pelayanan --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <i class="bi bi-clock-fill fs-1"
                                style="color: #bd7657;"></i>
                        </div>
                        <h5 class="fw-bold">Informasi Pemesanan</h5>
                        <p class="text-muted mb-0">
                            Pemesanan dapat dilakukan melalui Online,
                            atau datang langsung kelokasi store.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


@endsection