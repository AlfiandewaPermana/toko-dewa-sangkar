@extends('public.layouts.app')

@section('title', 'Home | Toko Dewa Sangkar')

@section('content')

<!-- HERO -->
<section class="py-5"
         style="background:linear-gradient(110deg,#30251d,#72502b);color:white;">

    <div class="container">

        <div class="row align-items-center py-5">

            <div class="col-lg-7">

                <span class="badge mb-3"
                      style="background:#e9bd75;color:#30251d;">
                    Selamat Datang di Toko Dewa Sangkar
                </span>

                <h1 class="display-4 fw-bold">
                    {{ $profile?->shop_name ?? 'Toko Dewa Sangkar' }}
                </h1>

                <h5 style="color:#e9bd75;">
                    {{ $profile?->tagline ?? 'Pilihan Sangkar untuk Pecinta Burung' }}
                </h5>

                <p class="mt-3">
                    {{ $profile?->description ?? 'Temukan berbagai pilihan sangkar burung untuk memenuhi kebutuhan para pecinta burung.' }}
                </p>

                <div class="d-flex gap-2 flex-wrap mt-4">

                    <a href="{{ route('public.products') }}"
                       class="btn btn-light">
                        Lihat Produk
                    </a>

                    <a href="{{ route('public.about') }}"
                       class="btn btn-outline-light">
                        Tentang Kami
                    </a>

                </div>

            </div>

            <div class="col-lg-5 mt-4 mt-lg-0">

                @if($profile?->hero_image)

                    <img src="{{ asset('storage/'.$profile->hero_image) }}"
                         alt="Toko Dewa Sangkar"
                         class="img-fluid rounded-4 shadow"
                         style="width:100%;height:320px;object-fit:cover;">

                @else

                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="height:320px;background:#f8f5ef;color:#72502b;">

                        <div class="text-center">
                            <i class="bi bi-shop display-1"></i>
                            <p class="mt-3">TOKO DEWA SANGKAR</p>
                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

<!-- TENTANG KAMI -->
<section class="section">

    <div class="container">

        <div class="row align-items-center g-4">

            <div class="col-lg-8">

                <h2 class="section-title">Tentang Toko Kami</h2>

                <p class="text-muted">
                    {{ $profile?->description ?? 'Informasi Toko Dewa Sangkar akan ditampilkan di sini.' }}
                </p>

                <a href="{{ route('public.about') }}"
                   class="btn btn-brown">
                    Selengkapnya
                </a>

            </div>

            <div class="col-lg-4">

                <div class="p-4 rounded-4"
                     style="background:#f8f5ef;">

                    <h5>Visi Kami</h5>

                    <p class="text-muted mb-0">
                        {{ $profile?->vision ?? 'Informasi visi toko belum tersedia.' }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- PRODUK TERBARU -->
<section class="section" style="background:#f8f5ef;">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">Produk Pilihan</h2>

            <p class="section-subtitle">
                Pilihan sangkar burung dari Toko Dewa Sangkar.
            </p>

        </div>

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-md-6 col-lg-3">

                    <div class="card content-card">

                        @if($product->image)

                            <img src="{{ asset('storage/'.$product->image) }}"
                                 class="product-image"
                                 alt="{{ $product->name }}">

                        @else

                            <div class="empty-image">
                                <i class="bi bi-box-seam"></i>
                            </div>

                        @endif

                        <div class="card-body">

                            <span class="badge category-badge mb-2">
                                {{ $product->category?->name ?? 'Produk Sangkar' }}
                            </span>

                            <h5>{{ $product->name }}</h5>

                            <p class="text-muted small">
                                {{ \Illuminate\Support\Str::limit($product->description ?? '', 80) }}
                            </p>

                            <div class="price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('public.products.detail', $product->slug) }}"
                               class="btn btn-brown btn-sm mt-3">
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center text-muted">
                    Belum ada produk yang dipublikasikan.
                </div>

            @endforelse

        </div>

        <div class="text-center mt-5">

            <a href="{{ route('public.products') }}"
               class="btn btn-brown">
                Lihat Semua Produk
            </a>

        </div>

    </div>

</section>

<!-- ARTIKEL -->
<section class="section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">Artikel dan Informasi</h2>

            <p class="section-subtitle">
                Informasi dan tips seputar sangkar burung.
            </p>

        </div>

        <div class="row g-4">

            @forelse($articles as $article)

                <div class="col-md-4">

                    <div class="card content-card">

                        @if($article->image)

                            <img src="{{ asset('storage/'.$article->image) }}"
                                 class="article-image"
                                 alt="{{ $article->title }}">

                        @else

                            <div class="empty-image">
                                <i class="bi bi-newspaper"></i>
                            </div>

                        @endif

                        <div class="card-body">

                            <h5>{{ $article->title }}</h5>

                            <p class="text-muted small">
                                {{ \Illuminate\Support\Str::limit($article->excerpt ?? $article->content, 100) }}
                            </p>

                            <a href="{{ route('public.articles.detail', $article->slug) }}"
                               class="btn btn-outline-secondary btn-sm">
                                Baca Artikel
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center text-muted">
                    Belum ada artikel yang dipublikasikan.
                </div>

            @endforelse

        </div>

        <div class="text-center mt-4">

            <a href="{{ route('public.articles') }}"
               class="btn btn-brown">
                Semua Artikel
            </a>

        </div>

    </div>

</section>

<!-- GALERI -->
<section class="section" style="background:#f8f5ef;">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">Galeri Toko</h2>

            <p class="section-subtitle">
                Koleksi dan dokumentasi Toko Dewa Sangkar.
            </p>

        </div>

        <div class="row g-4">

            @forelse($galleries as $gallery)

                <div class="col-md-4 col-lg-3">

                    <div class="card content-card">

                        <img src="{{ asset('storage/'.$gallery->image) }}"
                             class="gallery-image"
                             alt="{{ $gallery->title }}">

                        <div class="card-body">
                            <h6>{{ $gallery->title }}</h6>
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center text-muted">
                    Belum ada foto galeri.
                </div>

            @endforelse

        </div>

        <div class="text-center mt-4">

            <a href="{{ route('public.galleries') }}"
               class="btn btn-brown">
                Lihat Semua Galeri
            </a>

        </div>

    </div>

</section>

<!-- KONTAK -->
<section class="section text-white"
         style="background:#30251d;">

    <div class="container text-center">

        <h2 class="text-white fw-bold">Hubungi Toko Dewa Sangkar</h2>

        <p class="mt-3">
            Hubungi kami untuk mendapatkan informasi lebih lanjut.
        </p>

        <a href="{{ route('public.contact') }}"
           class="btn btn-light mt-3">
            Informasi Kontak
        </a>

    </div>

</section>

@endsection
