@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <span class="text-uppercase small fw-semibold" style="color:#bd7657;">
            Myla Snack Admin
        </span>
        <h2 class="fw-bold" style="color:#68452f;">Tambah Kategori</h2>
        <p class="text-muted">Tambahkan kategori produk baru.</p>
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


            <form action="{{ route('admin.kategori.store') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text"
                        name="nama_kategori"
                        class="form-control"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Snack Box"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi"
                        class="form-control"
                        rows="4"
                        placeholder="Tuliskan deskripsi kategori...">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Upload Foto Kategori --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Kategori</label>
                    <input type="file"
                        name="foto"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <button type="submit"
                    class="btn text-white"
                    style="background:#68452f;">
                    Simpan Kategori
                </button>

                <a href="{{ route('admin.kategori.index') }}"
                    class="btn btn-outline-secondary">
                    Batal
                </a>
            </form>


            <a href="{{ route('admin.kategori.index') }}"
                class="btn btn-outline-secondary">
                Batal
            </a>
            </form>

        </div>
    </div>

</div>
@endsection