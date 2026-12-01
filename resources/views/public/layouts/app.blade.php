<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Toko Dewa Sangkar')</title>

    <meta name="description"
          content="{{ $profile?->tagline ?? 'Katalog sangkar burung Toko Dewa Sangkar' }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brown: #72502b;
            --dark-brown: #30251d;
            --gold: #e9bd75;
            --cream: #f8f5ef;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
            background: #fff;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .navbar-brand {
            color: var(--brown);
            font-weight: 700;
        }

        .nav-link {
            color: #444;
            font-weight: 500;
            padding: 10px 13px !important;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--brown);
        }

        .btn-brown {
            background: var(--brown);
            color: white;
            border: none;
            padding: 10px 20px;
        }

        .btn-brown:hover {
            background: var(--dark-brown);
            color: white;
        }

        .section {
            padding: 70px 0;
        }

        .section-title {
            color: var(--dark-brown);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: #777;
            margin-bottom: 35px;
        }

        .content-card {
            border: none;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
            height: 100%;
        }

        .product-image {
            height: 230px;
            width: 100%;
            object-fit: cover;
            background: var(--cream);
        }

        .article-image {
            height: 210px;
            width: 100%;
            object-fit: cover;
            background: var(--cream);
        }

        .gallery-image {
            height: 230px;
            width: 100%;
            object-fit: cover;
        }

        .price {
            color: var(--brown);
            font-weight: bold;
            font-size: 18px;
        }

        .category-badge {
            background: #efe3d2;
            color: var(--brown);
        }

        .page-header {
            background: var(--cream);
            padding: 65px 0;
            text-align: center;
        }

        .page-header h1 {
            font-weight: 800;
            color: var(--dark-brown);
        }

        .footer {
            background: #211911;
            color: #ddd;
            padding: 35px 0;
            margin-top: 40px;
        }

        .footer a {
            color: #e9bd75;
            text-decoration: none;
        }

        .empty-image {
            height: 210px;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aa9478;
            font-size: 45px;
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $siteProfile = $profile ?? null;
@endphp

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-shop"></i>
            {{ $siteProfile?->shop_name ?? 'TOKO DEWA SANGKAR' }}
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('public.about') }}"
                       class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('public.products') }}"
                       class="nav-link {{ request()->routeIs('public.products*') ? 'active' : '' }}">
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('public.articles') }}"
                       class="nav-link {{ request()->routeIs('public.articles*') ? 'active' : '' }}">
                        Artikel
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('public.galleries') }}"
                       class="nav-link {{ request()->routeIs('public.galleries') ? 'active' : '' }}">
                        Galeri
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('public.contact') }}"
                       class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}">
                        Kontak
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="{{ route('admin.login') }}"
                       class="btn btn-brown btn-sm">
                        Login Admin
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- KONTEN HALAMAN -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="footer">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-6">

                <h5>
                    {{ $siteProfile?->shop_name ?? 'Toko Dewa Sangkar' }}
                </h5>

                <p class="small">
                    {{ $siteProfile?->tagline ?? 'Pilihan Sangkar untuk Pecinta Burung.' }}
                </p>

            </div>

            <div class="col-md-3">

                <h6>Informasi</h6>

                <p class="small mb-1">
                    {{ $siteProfile?->address ?? 'Alamat belum tersedia.' }}
                </p>

                <p class="small mb-0">
                    {{ $siteProfile?->phone ?? '' }}
                </p>

            </div>

            <div class="col-md-3">

                <h6>Hubungi Kami</h6>

                @if($siteProfile?->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteProfile->whatsapp) }}"
                       target="_blank"
                       rel="noopener">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                @else
                    <p class="small">Kontak belum tersedia.</p>
                @endif

            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center small">
            &copy; {{ date('Y') }}
            Toko Dewa Sangkar. All rights reserved.
        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
