@extends('admin.layouts.app')

@section('title', 'Dashboard Administrator')
@section('page-title', 'Dashboard Administrator')

@section('content')

<div class="mb-4">
    <h4>Selamat Datang, {{ session('admin_name') }}!</h4>

    <p class="text-muted">
        Berikut ringkasan pengelolaan website Toko Dewa Sangkar.
    </p>
</div>

<!-- STATISTIK -->
<div class="row g-3">

    <!-- TOTAL PRODUK -->
    <div class="col-md-3 col-sm-6">
        <div class="card content-card">
            <div class="card-body d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-2">Total Produk</p>
                    <h3>{{ $totalProduk }}</h3>
                </div>

                <div class="fs-2 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- TOTAL KATEGORI -->
    <div class="col-md-3 col-sm-6">
        <div class="card content-card">
            <div class="card-body d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-2">Kategori</p>
                    <h3>{{ $totalKategori }}</h3>
                </div>

                <div class="fs-2 text-success">
                    <i class="bi bi-tags"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- TOTAL ARTIKEL -->
    <div class="col-md-3 col-sm-6">
        <div class="card content-card">
            <div class="card-body d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-2">Artikel</p>
                    <h3>{{ $totalArtikel }}</h3>
                </div>

                <div class="fs-2 text-warning">
                    <i class="bi bi-newspaper"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- TOTAL GALERI -->
    <div class="col-md-3 col-sm-6">
        <div class="card content-card">
            <div class="card-body d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-2">Galeri</p>
                    <h3>{{ $totalGaleri }}</h3>
                </div>

                <div class="fs-2 text-danger">
                    <i class="bi bi-images"></i>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- PRODUK TERBARU -->
<div class="card content-card mt-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="mb-0">Produk Terbaru</h5>

            <a href="{{ route('admin.products.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua Produk
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($produkTerbaru as $index => $produk)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $produk->name }}</td>

                            <td>
                                Rp {{ number_format($produk->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $produk->stock }}</td>

                            <td>
                                @if($produk->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="text-center text-muted py-4">
                                Belum ada data produk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
