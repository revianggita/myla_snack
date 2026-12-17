@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">
        <span class="text-uppercase small fw-semibold"
              style="color:#bd7657;">
            Myla Snack Admin
        </span>

        <h2 class="fw-bold" style="color:#68452f;">
            Edit Kategori
        </h2>

        <p class="text-muted">
            Perbarui nama, deskripsi, dan foto kategori produk.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            {{-- Pesan error --}}
            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Edit --}}
            <form action="{{ route('admin.kategori.update', $kategori->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Nama Kategori --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           placeholder="Masukkan nama kategori"
                           required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan deskripsi kategori...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                </div>

                {{-- Foto Saat Ini --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Foto Kategori Saat Ini
                    </label>

                    <div class="mb-3">
                        @if($kategori->foto)
                            <img src="{{ asset('storage/' . $kategori->foto) }}"
                                 alt="{{ $kategori->nama_kategori }}"
                                 class="rounded-3 border"
                                 style="width:220px; height:160px; object-fit:cover;">

                            <p class="text-muted small mt-2">
                                Foto yang sedang digunakan.
                            </p>
                        @else
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="width:220px; height:160px; background:#f3e8da;">
                                <span class="text-muted">
                                    Belum ada foto
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Upload Foto Baru --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Ganti Foto Kategori
                    </label>

                    <input type="file"
                           name="foto"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Pilih foto baru jika ingin mengganti foto lama.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit"
                            class="btn text-white px-4"
                            style="background:#68452f;">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.kategori.index') }}"
                       class="btn btn-outline-secondary px-4">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
