@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Produk</h2>
        <p class="text-muted">Perbarui informasi produk Myla Snack.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.produk.update', $produk->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk', $produk->nama_produk) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        @foreach(['Jajanan Pasar', 'Snack Box', 'Nasi Box', 'Rice Bowl', 'Katering'] as $kategori)
                            <option value="{{ $kategori }}"
                                @selected(old('kategori', $produk->kategori) == $kategori)>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga"
                           class="form-control" min="0"
                           value="{{ old('harga', $produk->harga) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>

                    @if($produk->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $produk->foto) }}"
                                 width="120" class="rounded-3"
                                 alt="{{ $produk->nama_produk }}">
                        </div>
                    @endif

                    <input type="file" name="foto"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Produk</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" @selected(old('status', $produk->status) == 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $produk->status) == 'nonaktif')>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-dark">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.produk.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>
            </form>

        </div>
    </div>

</div>
@endsection
