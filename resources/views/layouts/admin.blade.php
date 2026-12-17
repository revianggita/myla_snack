<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Myla Snack')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cream: #fffaf2;
            --brown: #68452f;
            --dark-brown: #4b3022;
            --terracotta: #bd7657;
            --light-brown: #ead8c5;
            --sidebar-width: 260px;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f7f3ed;
            color: #49372c;
        }

        .admin-sidebar {
            width: var(--sidebar-width) !important;
            background-color: var(--dark-brown) !important;
            color: white !important;
            border: 0;
            overflow-y: auto;
        }

        .admin-brand {
            color: white;
            font-size: 23px;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-brand span {
            color: #e7b18f;
        }

        .sidebar-label {
            color: #c9b5a6;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            margin: 25px 12px 10px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 10px;
            color: #eaded5;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--terracotta);
            color: white;
        }

        .admin-main {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background: white;
            padding: 17px 30px;
            border-bottom: 1px solid #eee7df;
        }

        .admin-content {
            padding: 30px;
            flex: 1;
        }

        .admin-card {
            background: white;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(75, 48, 34, .05);
        }

        .admin-footer {
            padding: 18px 30px;
            color: #8b7b70;
            font-size: 12px;
            text-align: center;
        }

        /* SIDEBAR DESKTOP */
        @media (min-width: 992px) {
            .admin-sidebar {
                position: fixed !important;
                top: 0;
                bottom: 0;
                left: 0;
                height: 100vh;
                z-index: 1030;
                transform: none !important;
                visibility: visible !important;
            }

            .admin-sidebar .offcanvas-body {
                display: flex !important;
                flex-direction: column;
                height: 100%;
            }

            .admin-main {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
        }

        .btn-admin {
            background: var(--terracotta);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 9px 16px;
        }

        .btn-admin:hover {
            background: var(--brown);
            color: white;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                width: 280px !important;
                background-color: var(--dark-brown) !important;
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }

            .admin-content {
                padding: 20px 15px;
            }

            .admin-topbar {
                padding: 14px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @php
    $pengaduanBaru = \App\Models\Pengaduan::where(
    'status_pengaduan',
    'baru'
    )->count();
    @endphp

    <!-- SIDEBAR -->
    <aside class="offcanvas-lg offcanvas-start admin-sidebar"
        tabindex="-1" id="adminSidebar">

        <div class="offcanvas-header d-lg-none">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                Myla <span>Snack</span>
            </a>
            <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar">
            </button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-4">

            <div class="d-none d-lg-block mb-4">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                    Myla <span>Snack</span>
                </a>
                <div class="small mt-1" style="color:#c9b5a6;">
                    Administrator Panel
                </div>
            </div>

            <div class="sidebar-label mt-2">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
                class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.produk.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                Kelola Produk
            </a>

            <a href="{{ route('admin.kategori.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                Kelola Kategori
            </a>
            <a href="{{ route('admin.pesanan.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">

                <i class="bi bi-clipboard-check"></i>
                Konfirmasi Pesanan

            </a>

            <a href="{{ route('admin.pengaduan.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">

                <i class="bi bi-chat-left-text"></i>

                <span class="flex-grow-1">
                    Pengaduan Pelanggan
                </span>

                @if($pengaduanBaru > 0)
                <span class="badge rounded-pill bg-warning text-dark">
                    {{ $pengaduanBaru }}
                </span>
                @endif

            </a>

            <div class="sidebar-label">Website</div>

            <a href="{{ route('home') }}" class="sidebar-link">
                <i class="bi bi-globe"></i>
                Lihat Website
            </a>

            <div class="mt-auto pt-4">
                <div class="border-top pt-3" style="border-color:#765b49 !important;">
                    <div class="small mb-3" style="color:#c9b5a6;">
                        Login sebagai
                        <div class="text-white fw-semibold mt-1">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-link w-100 border-0"
                            style="background:rgba(255,255,255,.08);">
                            <i class="bi bi-box-arrow-left"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </aside>

    <!-- MAIN -->
    <div class="admin-main">

        <header class="admin-topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebar">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <div>
                    <div class="fw-semibold">Panel Administrator</div>
                    <small class="text-muted">Pengelolaan Myla Snack</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:38px;height:38px;background:#f3e4d8;color:#68452f;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="d-none d-sm-block">
                    <div class="small fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="text-muted" style="font-size:11px;">Administrator</div>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

        <footer class="admin-footer">
            © {{ date('Y') }} Myla Snack. All Rights Reserved.
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>

</html>