@extends('public.layouts.app')

@section('title', $product->name . ' | Toko Dewa Sangkar')

@section('content')

@php
    $whatsapp = $profile?->whatsapp
        ? preg_replace('/\D+/', '', $profile->whatsapp)
        : null;
@endphp

<!-- HEADER -->
<section class="page-header">
    <div class="container">
        <h1>Detail Produk</h1>
        <p class="text-muted mb-0">
            Informasi lengkap produk Toko Dewa Sangkar.
        </p>
    </div>
</section>

<!-- DETAIL PRODUK -->
<section class="section">

    <div class="container">

        <!-- BREADCRUMB -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('public.products') }}">Produk</a>
                </li>

                <li class="breadcrumb-item active">
                    {{ $product->name }}
                </li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">

            <!-- FOTO PRODUK -->
            <div class="col-lg-6">

                @if($product->image)

                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        alt="{{ $product->name }}"
                        class="img-fluid rounded-4 shadow-sm"
                        style="width:100%;height:450px;object-fit:cover;"
                    >

                @else

                    <div class="empty-image rounded-4"
                         style="height:450px;">
                        <i class="bi bi-box-seam display-1"></i>
                    </div>

                @endif

            </div>

            <!-- INFORMASI PRODUK -->
            <div class="col-lg-6">

                <span class="badge category-badge mb-3">
                    {{ $product->category?->name ?? 'Produk Sangkar' }}
                </span>

                <h2 class="fw-bold mb-3">
                    {{ $product->name }}
                </h2>

                <h3 class="price mb-4">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h3>

                <hr>

                <h5 class="fw-bold mt-4">
                    Deskripsi Produk
                </h5>

                <div class="text-muted mt-2"
                     style="line-height:1.9;white-space:pre-line;">

                    {{ $product->description ?? 'Belum ada deskripsi produk.' }}

                </div>

                <div class="mt-4">

                    <h6 class="fw-bold">Ketersediaan Produk</h6>

                    @if($product->stock > 0)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i>
                            Tersedia
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Stok Habis
                        </span>
                    @endif

                </div>

                <hr class="my-4">

                <!-- TOMBOL WHATSAPP -->
                @if($whatsapp)

                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Toko Dewa Sangkar, saya tertarik dengan produk '.$product->name.'. Mohon informasi lebih lanjut.') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-success btn-lg w-100 mb-3"
                    >
                        <i class="bi bi-whatsapp"></i>
                        Tanya Produk melalui WhatsApp
                    </a>

                @else

                    <a href="{{ route('public.contact') }}"
                       class="btn btn-success btn-lg w-100 mb-3">
                        <i class="bi bi-telephone"></i>
                        Hubungi Kami
                    </a>

                @endif

                <a href="{{ route('public.products') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Katalog Produk
                </a>

            </div>

        </div>

    </div>

</section>

@endsection
