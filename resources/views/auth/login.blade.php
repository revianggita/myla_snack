@extends('layouts.app')

@section('title', 'Login - Myla Snack')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <h2 class="section-title">Login</h2>
                            <p class="text-secondary">
                                Selamat datang kembali di Myla Snack.
                            </p>
                        </div>

                        <form>
                            <div class="mb-3">
                                <label class="form-label">
                                    Email
                                </label>
                                <input type="email"
                                       class="form-control rounded-3"
                                       placeholder="Masukkan email"
                                       required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Password
                                </label>
                                <input type="password"
                                       class="form-control rounded-3"
                                       placeholder="Masukkan password"
                                       required>
                            </div>

                            <button type="button"
                                    class="btn btn-main w-100">
                                Login
                            </button>
                        </form>

                        <p class="text-center text-secondary mt-4 mb-0">
                            Belum memiliki akun?
                            <a href="#"
                               style="color:#bd7657;">
                                Daftar di sini
                            </a>
                        </p>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
