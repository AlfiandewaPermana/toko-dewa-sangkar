@extends('public.layouts.app')

@section('title', $article->title . ' | Toko Dewa Sangkar')

@section('content')

<!-- HEADER -->
<section class="page-header">
    <div class="container">

        <h1>Detail Artikel</h1>

        <p class="text-muted mb-0">
            Informasi seputar Toko Dewa Sangkar.
        </p>

    </div>
</section>

<!-- ISI ARTIKEL -->
<section class="section">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <!-- BREADCRUMB -->
                <nav aria-label="breadcrumb" class="mb-4">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('public.articles') }}">Artikel</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Detail Artikel
                        </li>

                    </ol>

                </nav>

                <!-- JUDUL -->
                <h2 class="fw-bold mb-3">
                    {{ $article->title }}
                </h2>

                <!-- TANGGAL -->
                <p class="text-muted mb-4">
                    <i class="bi bi-calendar3"></i>

                    {{ $article->published_at?->format('d F Y') ?? $article->created_at?->format('d F Y') }}

                    <span class="mx-2">|</span>

                    <i class="bi bi-shop"></i>
                    Toko Dewa Sangkar
                </p>

                <!-- GAMBAR ARTIKEL -->
                @if($article->image)

                    <img
                        src="{{ asset('storage/'.$article->image) }}"
                        alt="{{ $article->title }}"
                        class="img-fluid rounded-4 shadow-sm mb-4"
                        style="width:100%;max-height:450px;object-fit:cover;"
                    >

                @endif

                <!-- RINGKASAN -->
                @if($article->excerpt)

                    <div class="p-4 rounded-3 mb-4"
                         style="background:#f8f5ef;border-left:4px solid #72502b;">

                        <strong>Ringkasan Artikel</strong>

                        <p class="text-muted mb-0 mt-2">
                            {{ $article->excerpt }}
                        </p>

                    </div>

                @endif

                <!-- KONTEN UTAMA -->
                <article class="text-muted"
                         style="font-size:16px;line-height:2;white-space:pre-line;">

                    {{ $article->content }}

                </article>

                <hr class="my-5">

                <!-- TOMBOL KEMBALI -->
                <a href="{{ route('public.articles') }}"
                   class="btn btn-brown">

                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Daftar Artikel

                </a>

            </div>

        </div>

    </div>

</section>

@endsection
