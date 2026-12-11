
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

    <style>
        :root {
            --cream: #fffaf2;
            --brown: #68452f;
            --terracotta: #bd7657;
            --light-brown: #ead8c5;
        }

        /* GLOBAL LAYOUT */
        html, body {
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
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .navbar-brand {
            color: var(--brown);
            font-weight: 700;
            font-size: 25px;
        }

        .nav-link {
            color: var(--brown);
            font-weight: 500;
        }

        .nav-link:hover {
            color: var(--terracotta);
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

                    <li class="nav-item">
                        <a class="btn btn-main" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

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
