@extends('admin.layouts.app')

@section('title', 'Galeri')
@section('page-title', 'Galeri')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4>Galeri Toko Dewa Sangkar</h4>
        <p class="text-muted mb-0">
            Kelola dokumentasi dan foto produk sangkar.
        </p>
    </div>

    <a href="{{ route('admin.galleries.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Foto
    </a>
</div>

<div class="card content-card">
    <div class="card-body">

        <div class="row g-4">

            @forelse($galleries as $gallery)

                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm">

                        <img
                            src="{{ asset('storage/'.$gallery->image) }}"
                            class="card-img-top"
                            alt="{{ $gallery->title }}"
                            style="height:200px;object-fit:cover;"
                        >

                        <div class="card-body">

                            <h6 class="card-title">
                                {{ $gallery->title }}
                            </h6>

                            <p class="text-muted small">
                                {{ $gallery->description ?: 'Tidak ada deskripsi.' }}
                            </p>

                            <p class="small mb-2">
                                Urutan: {{ $gallery->sort_order }}
                            </p>

                            @if($gallery->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif

                        </div>

                        <div class="card-footer bg-white">

                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form
                                action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-images fs-1"></i>
                    <p class="mt-2">Belum ada foto galeri.</p>
                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $galleries->links() }}
        </div>

    </div>
</div>

@endsection
