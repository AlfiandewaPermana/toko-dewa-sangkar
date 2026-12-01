@extends('admin.layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')

<div class="mb-4">
    <h4>Tambah Produk Sangkar</h4>
    <p class="text-muted">
        Masukkan informasi produk sangkar Toko Dewa Sangkar.
    </p>
</div>

<div class="card content-card">
    <div class="card-body p-4">

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Sangkar Murai Batu Premium"
                       maxlength="255"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Produk</label>

                <select name="category_id" class="form-select">
                    <option value="">Pilih Kategori (Opsional)</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @if($categories->isEmpty())
                    <small class="text-danger">
                        Belum ada kategori aktif. Silakan tambahkan kategori terlebih dahulu.
                    </small>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>

                <textarea name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Jelaskan bahan, ukuran, bentuk, dan keunggulan produk...">{{ old('description') }}</textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Produk (Rp)</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ old('price', 0) }}"
                           min="0"
                           step="0.01"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Produk</label>

                    <input type="number"
                           name="stock"
                           class="form-control"
                           value="{{ old('stock', 0) }}"
                           min="0"
                           required>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Foto Produk</label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-4">
                <label class="form-label">Status Produk</label>

                <select name="status" class="form-select" required>
                    <option value="active"
                        {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive"
                        {{ old('status') == 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Produk
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
