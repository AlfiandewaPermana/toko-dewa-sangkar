@extends('public.layouts.app')

@section('title', 'Katalog Produk | Toko Dewa Sangkar')

@section('content')

<!-- HEADER HALAMAN -->
<section class="page-header">
    <div class="container">
        <h1>Katalog Produk</h1>
        <p class="text-muted mb-0">
            Temukan berbagai pilihan sangkar burung dari Toko Dewa Sangkar.
        </p>
    </div>
</section>

<!-- DAFTAR PRODUK -->
<section class="section">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="section-title">Semua Produk</h4>
                <p class="text-muted mb-0">
                    Koleksi produk sangkar burung kami.
                </p>
            </div>

            <span class="badge category-badge">
                {{ $products->total() }} Produk
            </span>
        </div>

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-md-6 col-lg-3">

                    <div class="card content-card">

                        @if($product->image)

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                class="product-image"
                                alt="{{ $product->name }}"
                            >

                        @else

                            <div class="empty-image">
                                <i class="bi bi-box-seam"></i>
                            </div>

                        @endif

                        <div class="card-body">

                            <span class="badge category-badge mb-2">
                                {{ $product->category?->name ?? 'Produk Sangkar' }}
                            </span>

                            <h5 class="card-title">
                                {{ $product->name }}
                            </h5>

                            <p class="text-muted small">
                                {{ \Illuminate\Support\Str::limit($product->description ?? 'Produk sangkar Toko Dewa Sangkar.', 100) }}
                            </p>

                            <div class="price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('public.products.detail', $product->slug) }}"
                               class="btn btn-brown btn-sm mt-3 w-100">
                                Lihat Detail Produk
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center py-5">

                        <i class="bi bi-box-seam display-3 text-secondary"></i>

                        <h5 class="mt-3">
                            Belum Ada Produk
                        </h5>

                        <p class="text-muted">
                            Produk sangkar akan ditampilkan di halaman ini.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-5 d-flex justify-content-center">
            {{ $products->links() }}
        </div>

    </div>

</section>

@endsection
