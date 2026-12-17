@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Kelola Produk</h2>
            <p class="text-muted">Daftar produk Myla Snack</p>
        </div>

        <a href="{{ route('admin.produk.create') }}"
           class="btn btn-dark rounded-3">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produk as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($item->foto)
                                        <img
                                            src="{{ asset('storage/' . $item->foto) }}"
                                            width="65"
                                            height="55"
                                            class="rounded-3"
                                            style="object-fit: cover;"
                                            alt="{{ $item->nama_produk }}"
                                        >
                                    @else
                                        <span class="text-muted">Belum ada foto</span>
                                    @endif
                                </td>

                                <td>{{ $item->nama_produk }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>Rp{{ number_format((float) $item->harga, 0, ',', '.') }}</td>

                                <td>
                                    @if($item->status == 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.produk.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.produk.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-outline-secondary mt-3">
        Kembali ke Dashboard
    </a>

</div>
@endsection
