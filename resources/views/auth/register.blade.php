@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Daftar Pelanggan</h2>
                        <p class="text-muted">
                            Bergabung dengan Myla Snack dan nikmati kemudahan pemesanan.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama"
                                class="form-control rounded-3"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                class="form-control rounded-3"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="no_telepon"
                                class="form-control rounded-3"
                                value="{{ old('no_telepon') }}"
                                placeholder="08xxxxxxxxxx"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                class="form-control rounded-3"
                                rows="2"
                                placeholder="Masukkan alamat lengkap"
                                required>{{ old('alamat') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                class="form-control rounded-3"
                                placeholder="Minimal 8 karakter"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password"
                                name="password_confirmation"
                                class="form-control rounded-3"
                                placeholder="Ulangi password"
                                required>
                        </div>

                        <button type="submit"
                            class="btn btn-dark w-100 rounded-pill py-2">
                            Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}"
                                class="text-decoration-none fw-semibold">
                                Login di sini
                            </a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
