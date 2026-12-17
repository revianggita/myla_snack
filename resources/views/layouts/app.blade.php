<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Myla Snack')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cream: #fffaf2;
            --brown: #68452f;
            --terracotta: #bd7657;
            --light-brown: #ead8c5;
        }

        /* GLOBAL LAYOUT */
        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: #49372c;

            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            background: #fffaf2;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
            padding: 8px 0;
        }

        .navbar-brand {
            color: var(--brown);
            font-weight: 700;
            font-size: 21px;
            white-space: nowrap;
        }

        .navbar-nav {
            gap: 0 !important;
        }

        .navbar-nav .nav-link {
            color: var(--brown);
            font-weight: 500;
            font-size: 12px;
            padding: 7px 8px !important;
            white-space: nowrap;
        }

        .navbar-nav .nav-link:hover {
            color: var(--terracotta);
        }

        .navbar-nav .btn-main {
            font-size: 12px;
            padding: 7px 15px;
            white-space: nowrap;
        }

        .navbar-nav .nav-link i {
            font-size: 12px;
        }


        /* BUTTON */
        .btn-main {
            background: var(--terracotta);
            color: white;
            border-radius: 25px;
            padding: 10px 24px;
            border: none;
        }

        .btn-main:hover {
            background: var(--brown);
            color: white;
        }

        /* SECTION */
        .section-title {
            color: var(--brown);
            font-weight: 700;
        }

        /* MAIN CONTENT */
        main {
            flex: 1 0 auto;
            width: 100%;
        }

        /* FOOTER */
        footer {
            background: var(--brown);
            color: white;
            padding: 35px 0;
            margin-top: 60px;
            width: 100%;
            flex-shrink: 0;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                Myla Snack
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('produk.index') }}">
                            Produk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">
                            Tentang Kami
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#kontak">
                            Kontak
                        </a>
                    </li>

                    @auth
                    @if(auth()->user()->role === 'admin')
                    {{-- Menu Admin --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            Dashboard Admin
                        </a>
                    </li>
                    @else
                    {{-- Menu Pelanggan --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.keranjang.index') }}">
                            Keranjang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.voucher.index') }}">
                            Voucher Saya
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.testimoni.index') }}">
                            <i class="bi bi-star me-1"></i>
                            Testimoni
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.pengaduan.index') }}">
                            <i class="bi bi-chat-left-text me-1"></i>
                            Pengaduan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative"
                            href="{{ route('pelanggan.notifikasi.index') }}">

                            <i class="bi bi-bell-fill fs-5"></i>
                            Notifikasi

                            @php
                            $jumlahNotifikasi = \App\Models\NotifikasiPelanggan::where(
                            'pelanggan_id',
                            optional(
                            \App\Models\Pelanggan::where('user_id', auth()->id())->first()
                            )->id
                            )
                            ->where('sudah_dibaca', false)
                            ->count();
                            @endphp

                            @if($jumlahNotifikasi > 0)
                            <span class="badge bg-danger rounded-pill">
                                {{ $jumlahNotifikasi }}
                            </span>
                            @endif
                        </a>
                    </li>
                    @endif

                    {{-- Tombol Logout --}}
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-main">
                                Logout
                            </button>
                        </form>
                    </li>
                    @else
                    {{-- Menu Pengunjung --}}
                    <li class="nav-item">
                        <a class="btn btn-main" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                    @endauth


                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container text-center">

            <h4 class="fw-bold">Myla Snack</h4>

            <p class="mb-1">
                Sajian lezat untuk setiap momen.
            </p>

            <small>
                © {{ date('Y') }} Myla Snack. All Rights Reserved.
            </small>

        </div>
    </footer>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>