@extends('layouts.app')

@section('title', 'Buat Pengaduan - Myla Snack')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <a href="{{ route('pelanggan.pengaduan.index') }}"
                   class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Pengaduan
                </a>

                <h2 class="fw-bold mt-3" style="color: #68452f;">
                    Sampaikan Pengaduan
                </h2>

                <p class="text-muted">
                    Silakan sampaikan kendala atau keluhan Anda mengenai layanan Myla Snack.
                    Kami akan berusaha memberikan tanggapan terbaik.
                </p>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('pelanggan.pengaduan.store') }}"
                          method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Subjek Pengaduan
                            </label>

                            <input type="text"
                                   name="subjek"
                                   class="form-control rounded-3 @error('subjek') is-invalid @enderror"
                                   value="{{ old('subjek') }}"
                                   placeholder="Contoh: Pesanan tidak sesuai"
                                   required>

                            @error('subjek')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Detail Pengaduan
                            </label>

                            <textarea name="pesan"
                                      rows="6"
                                      class="form-control rounded-3 @error('pesan') is-invalid @enderror"
                                      placeholder="Ceritakan kendala atau keluhan Anda..."
                                      required>{{ old('pesan') }}</textarea>

                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pelanggan.pengaduan.index') }}"
                               class="btn btn-light rounded-3 px-4">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn rounded-3 px-4 text-white"
                                    style="background-color: #68452f;">
                                <i class="bi bi-send me-1"></i>
                                Kirim Pengaduan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
