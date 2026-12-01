<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | Toko Dewa Sangkar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #30251d;
            padding: 25px 15px;
            color: white;
        }

        .brand {
            color: #e9bd75;
            font-weight: bold;
            text-align: center;
            margin-bottom: 35px;
        }

        .sidebar-label {
            color: #b9aaa0;
            font-size: 11px;
            margin: 25px 10px 10px;
            text-transform: uppercase;
        }

        .menu-item {
            color: #e9e0d8;
            display: block;
            padding: 11px 13px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #8a6035;
            color: white;
        }

        .menu-item i {
            margin-right: 9px;
        }

        .main-content {
            min-height: 100vh;
            width: calc(100% - 250px);
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-bottom: 1px solid #eee;
        }

        .content {
            padding: 25px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        @media(max-width: 767px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .main-content {
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex flex-column flex-md-row">

    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-shop fs-3"></i>
            <br>
            TOKO DEWA SANGKAR
        </div>

        <div class="sidebar-label">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-label">Pengelolaan</div>

        <!-- MENU PROFIL TOKO -->
        <a href="{{ route('admin.profile.edit') }}"
           class="menu-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Profil Toko
        </a>

        <!-- MENU KATEGORI PRODUK -->
        <a href="{{ route('admin.categories.index') }}"
           class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Kategori Produk
        </a>

        <!-- MENU PRODUK SANGKAR -->
        <a href="{{ route('admin.products.index') }}"
           class="menu-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Produk Sangkar
        </a>

        <!-- MENU ARTIKEL -->
        <a href="{{ route('admin.articles.index') }}"
           class="menu-item {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i> Artikel
        </a>

        <!-- MENU GALERI -->
        <a href="{{ route('admin.galleries.index') }}"
           class="menu-item {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i> Galeri
        </a>

        <div class="sidebar-label">Laporan</div>

        <!-- MENU REPORT PDF -->
        <a href="{{ route('admin.reports.products') }}"
           class="menu-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-pdf"></i> Report PDF
        </a>

    </aside>

    <main class="main-content">

        <nav class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0">@yield('page-title')</h5>

                <small class="text-muted">
                    Toko Dewa Sangkar Management System
                </small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <span class="text-muted">
                    <i class="bi bi-person-circle"></i>
                    {{ session('admin_name') }}
                </span>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button class="btn btn-outline-danger btn-sm">
                        Logout
                    </button>
                </form>

            </div>

        </nav>

        <div class="content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <footer class="text-center text-muted small mt-5">
                &copy; 2026 Toko Dewa Sangkar. All rights reserved.
            </footer>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
