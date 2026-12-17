@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-uppercase small fw-semibold" style="color:#bd7657;">
                Myla Snack Admin
            </span>
            <h2 class="fw-bold mb-1" style="color:#68452f;">
                Kategori Produk
            </h2>
            <p class="text-muted mb-0">
                Kelola kategori produk agar katalog lebih terorganisir.
            </p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
            class="btn text-white rounded-3 px-4"
            style="background:#68452f;">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-3">
        @forelse($kategori as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between mb-3">
                        <div class="mb-3">
                            @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                alt="{{ $item->nama_kategori }}"
                                class="w-100 rounded-3"
                                style="height:180px; object-fit:cover;">
                            @else
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="height:180px; background:#fff1e5;">
                                <span class="text-muted">Belum ada foto</span>
                            </div>
                            @endif
                        </div>

                        <span class="badge rounded-pill align-self-start"
                            style="background:#f3e4d5;color:#68452f;">
                            {{ $item->produk_count }} Produk
                        </span>
                    </div>

                    <h5 class="fw-bold" style="color:#68452f;">
                        {{ $item->nama_kategori }}
                    </h5>

                    <p class="text-muted small">
                        {{ $item->deskripsi ?: 'Belum ada deskripsi kategori.' }}
                    </p>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('admin.kategori.edit', $item->id) }}"
                            class="btn btn-sm btn-outline-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-sm btn-outline-danger">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center py-5">
                    <div style="font-size:45px;">📦</div>
                    <h5 class="fw-bold mt-3">Belum Ada Kategori</h5>
                    <p class="text-muted">Silakan tambahkan kategori pertama.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="btn btn-outline-secondary mt-4">
        Kembali ke Dashboard
    </a>

</div>
@endsection