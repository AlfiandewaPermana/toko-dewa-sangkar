@extends('public.layouts.app')

@section('title', 'Galeri | Toko Dewa Sangkar')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Galeri Toko</h1>
        <p class="text-muted mb-0">
            Dokumentasi koleksi dan aktivitas Toko Dewa Sangkar.
        </p>
    </div>
</section>

<section class="section">

    <div class="container">

        <div class="mb-4">
            <h4 class="section-title">Koleksi Galeri</h4>
            <p class="text-muted">
                Berbagai foto produk dan dokumentasi toko kami.
            </p>
        </div>

        <div class="row g-4">

            @forelse($galleries as $gallery)

                <div class="col-md-6 col-lg-4">

                    <div class="card content-card">

                        <img
                            src="{{ asset('storage/'.$gallery->image) }}"
                            class="gallery-image"
                            alt="{{ $gallery->title }}"
                        >

                        <div class="card-body">

                            <h5>{{ $gallery->title }}</h5>

                            <p class="text-muted mb-0">
                                {{ $gallery->description ?? 'Dokumentasi Toko Dewa Sangkar.' }}
                            </p>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i class="bi bi-images display-3 text-secondary"></i>

                    <h5 class="mt-3">Belum Ada Foto Galeri</h5>

                    <p class="text-muted">
                        Dokumentasi Toko Dewa Sangkar akan ditampilkan di sini.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $galleries->links() }}
        </div>

    </div>

</section>

@endsection
