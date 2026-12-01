@extends('public.layouts.app')

@section('title', 'Artikel | Toko Dewa Sangkar')

@section('content')

<!-- HEADER HALAMAN -->
<section class="page-header">
    <div class="container">
        <h1>Artikel dan Informasi</h1>
        <p class="text-muted mb-0">
            Informasi, tips, dan wawasan seputar sangkar burung.
        </p>
    </div>
</section>

<!-- DAFTAR ARTIKEL -->
<section class="section">

    <div class="container">

        <div class="mb-4">
            <h4 class="section-title">Semua Artikel</h4>
            <p class="text-muted">
                Temukan informasi terbaru dari Toko Dewa Sangkar.
            </p>
        </div>

        <div class="row g-4">

            @forelse($articles as $article)

                <div class="col-md-6 col-lg-4">

                    <div class="card content-card">

                        @if($article->image)

                            <img
                                src="{{ asset('storage/'.$article->image) }}"
                                class="article-image"
                                alt="{{ $article->title }}"
                            >

                        @else

                            <div class="empty-image">
                                <i class="bi bi-newspaper"></i>
                            </div>

                        @endif

                        <div class="card-body">

                            <small class="text-muted">
                                <i class="bi bi-calendar3"></i>

                                {{ $article->published_at?->format('d M Y') ?? $article->created_at?->format('d M Y') }}
                            </small>

                            <h5 class="mt-3">
                                {{ $article->title }}
                            </h5>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($article->excerpt ?? $article->content, 130) }}
                            </p>

                            <a
                                href="{{ route('public.articles.detail', $article->slug) }}"
                                class="btn btn-brown btn-sm"
                            >
                                Baca Selengkapnya
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center py-5">

                        <i class="bi bi-newspaper display-3 text-secondary"></i>

                        <h5 class="mt-3">
                            Belum Ada Artikel
                        </h5>

                        <p class="text-muted">
                            Artikel dan informasi terbaru akan ditampilkan di sini.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>

    </div>

</section>

@endsection
