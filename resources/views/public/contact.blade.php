
@extends('public.layouts.app')

@section('title', 'Kontak | Toko Dewa Sangkar')

@section('content')

@php
    $whatsapp = $profile?->whatsapp
        ? preg_replace('/\D+/', '', $profile->whatsapp)
        : null;
@endphp

<section class="page-header">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <p class="text-muted mb-0">
            Kami siap membantu memberikan informasi produk Toko Dewa Sangkar.
        </p>
    </div>
</section>

<section class="section">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Informasi Kontak</h2>
            <p class="text-muted">
                Silakan hubungi kami melalui informasi berikut.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card content-card p-4 text-center">

                    <i class="bi bi-geo-alt display-5"
                       style="color:#72502b;"></i>

                    <h5 class="mt-3">Alamat Toko</h5>

                    <p class="text-muted mb-0">
                        {{ $profile?->address ?? 'Alamat toko belum tersedia.' }}
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card content-card p-4 text-center">

                    <i class="bi bi-telephone display-5"
                       style="color:#72502b;"></i>

                    <h5 class="mt-3">Telepon</h5>

                    <p class="text-muted mb-0">
                        @if($profile?->phone)
                            <a href="tel:{{ $profile->phone }}">
                                {{ $profile->phone }}
                            </a>
                        @else
                            Nomor telepon belum tersedia.
                        @endif
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card content-card p-4 text-center">

                    <i class="bi bi-envelope display-5"
                       style="color:#72502b;"></i>

                    <h5 class="mt-3">Email</h5>

                    <p class="text-muted mb-0">
                        @if($profile?->email)
                            <a href="mailto:{{ $profile->email }}">
                                {{ $profile->email }}
                            </a>
                        @else
                            Email belum tersedia.
                        @endif
                    </p>

                </div>
            </div>

        </div>

        <div class="row justify-content-center mt-4">

            <div class="col-lg-8">

                <div class="card content-card p-4 text-center">

                    <i class="bi bi-chat-dots display-5 text-success"></i>

                    <h4 class="mt-3">Hubungi Kami melalui WhatsApp</h4>

                    <p class="text-muted">
                        Silakan konsultasikan kebutuhan sangkar burung Anda.
                    </p>

                    @if($whatsapp)

                        <a
                            href="https://wa.me/{{ $whatsapp }}"
                            target="_blank"
                            rel="noopener"
                            class="btn btn-success"
                        >
                            <i class="bi bi-whatsapp"></i>
                            Chat WhatsApp
                        </a>

                    @else

                        <p class="text-muted mb-0">
                            Nomor WhatsApp belum tersedia.
                            Silakan lengkapi melalui Administrator.
                        </p>

                    @endif

                </div>

            </div>

        </div>

        @if($profile?->instagram || $profile?->facebook)

            <div class="text-center mt-5">

                <h5>Ikuti Media Sosial Kami</h5>

                @if($profile?->instagram)
                    <a href="{{ $profile->instagram }}"
                       target="_blank"
                       rel="noopener"
                       class="btn btn-outline-secondary m-2">
                        <i class="bi bi-instagram"></i> Instagram
                    </a>
                @endif

                @if($profile?->facebook)
                    <a href="{{ $profile->facebook }}"
                       target="_blank"
                       rel="noopener"
                       class="btn btn-outline-secondary m-2">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                @endif

            </div>

        @endif

    </div>

</section>

@endsection
