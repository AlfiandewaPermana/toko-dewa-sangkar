@extends('admin.layouts.app')

@section('title', 'Kategori Produk')
@section('page-title', 'Kategori Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4>Data Kategori Produk</h4>
        <p class="text-muted mb-0">
            Kelola kategori sangkar burung Toko Dewa Sangkar.
        </p>
    </div>

    <a href="{{ route('admin.categories.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Kategori
    </a>

</div>

<div class="card content-card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr>
                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $category->name }}</td>

                            <td>{{ $category->slug }}</td>

                            <td>
                                @if($category->status === 'active')
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>{{ $category->description ?: '-' }}</td>

                            <td>
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data kategori.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection
