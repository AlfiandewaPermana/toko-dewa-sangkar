@extends('public.layouts.app')

@section('title', 'Tentang Kami | Toko Dewa Sangkar')

@section('content')

<!-- HEADER HALAMAN -->
<section class="page-header">
    <div class="container">
        <h1>Tentang Kami</h1>
        <p class="text-muted mb-0">
            Mengenal lebih dekat Toko Dewa Sangkar.
        </p>
    </div>
</section>

<!-- PROFIL TOKO -->
<section class="section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                @if($profile?->hero_image)

                    <img
                        src="{{ asset('storage/'.$profile->hero_image) }}"
                        alt="Toko Dewa Sangkar"
                        class="img-fluid rounded-4 shadow"
                        style="width:100%;height:380px;object-fit:cover;"
                    >

                @elseif($profile?->logo)

                    <div class="p-5 text-center rounded-4"
                         style="background:#f8f5ef;">

                        <img
                            src="{{ asset('storage/'.$profile->logo) }}"
                            alt="Logo Toko Dewa Sangkar"
                            class="img-fluid"
                            style="max-height:250px;object-fit:contain;"
                        >

                    </div>

                @else

                    <div class="empty-image rounded-4"
                         style="height:380px;">
                        <i class="bi bi-shop"></i>
                    </div>

                @endif

            </div>

            <div class="col-lg-7">

                <span class="badge category-badge mb-3">
                    Profil Perusahaan
                </span>

                <h2 class="section-title">
                    {{ $profile?->shop_name ?? 'Toko Dewa Sangkar' }}
                </h2>

                <h5 style="color:#72502b;">
                    {{ $profile?->tagline ?? 'Pilihan Sangkar untuk Pecinta Burung' }}
                </h5>

                <div class="text-muted mt-4"
                     style="line-height:1.9;white-space:pre-line;">

                    {{ $profile?->description ?? 'Informasi mengenai Toko Dewa Sangkar belum tersedia. Silakan lengkapi melalui Dashboard Administrator.' }}

                </div>

                <div class="mt-4">

                    <a href="{{ route('public.products') }}"
                       class="btn btn-brown">
                        Lihat Katalog Produk
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- VISI DAN MISI -->
<section class="section" style="background:#f8f5ef;">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">Visi dan Misi</h2>

            <p class="section-subtitle">
                Arah dan komitmen Toko Dewa Sangkar.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="card content-card p-4">

                    <div class="mb-3">
                        <i class="bi bi-eye fs-1"
                           style="color:#72502b;"></i>
                    </div>

                    <h4>Visi Kami</h4>

                    <p class="text-muted mb-0"
                       style="white-space:pre-line;line-height:1.8;">

                        {{ $profile?->vision ?? 'Visi Toko Dewa Sangkar belum diisi.' }}

                    </p>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card content-card p-4">

                    <div class="mb-3">
                        <i class="bi bi-bullseye fs-1"
                           style="color:#72502b;"></i>
                    </div>

                    <h4>Misi Kami</h4>

                    <p class="text-muted mb-0"
                       style="white-space:pre-line;line-height:1.8;">

                        {{ $profile?->mission ?? 'Misi Toko Dewa Sangkar belum diisi.' }}

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- INFORMASI KONTAK -->
<section class="section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">Informasi Toko</h2>

            <p class="section-subtitle">
                Informasi dan kontak Toko Dewa Sangkar.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card content-card p-4 text-center">

                    <i class="bi bi-geo-alt fs-1"
                       style="color:#72502b;"></i>

                    <h5 class="mt-3">Alamat</h5>

                    <p class="text-muted mb-0">
                        {{ $profile?->address ?? 'Alamat belum tersedia.' }}
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card content-card p-4 text-center">

                    <i class="bi bi-telephone fs-1"
                       style="color:#72502b;"></i>

                    <h5 class="mt-3">Telepon</h5>

                    <p class="text-muted mb-0">
                        {{ $profile?->phone ?? 'Nomor telepon belum tersedia.' }}
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card content-card p-4 text-center">

                    <i class="bi bi-envelope fs-1"
                       style="color:#72502b;"></i>

                    <h5 class="mt-3">Email</h5>

                    <p class="text-muted mb-0">
                        {{ $profile?->email ?? 'Email belum tersedia.' }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
