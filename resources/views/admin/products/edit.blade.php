@extends('admin.layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')

<div class="mb-4">
    <h4>Edit Produk Sangkar</h4>
    <p class="text-muted">
        Perbarui informasi produk Toko Dewa Sangkar.
    </p>
</div>

<div class="card content-card">
    <div class="card-body p-4">

        <form
            action="{{ route('admin.products.update', $product->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $product->name) }}"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Produk</label>

                <select name="category_id" class="form-select">
                    <option value="">Tanpa Kategori</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Produk (Rp)</label>

                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        value="{{ old('price', $product->price) }}"
                        min="0"
                        step="0.01"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Produk</label>

                    <input
                        type="number"
                        name="stock"
                        class="form-control"
                        value="{{ old('stock', $product->stock) }}"
                        min="0"
                        required
                    >
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Foto Produk Saat Ini</label>

                <div class="mb-3">
                    @if($product->image)
                        <img
                            src="{{ asset('storage/'.$product->image) }}"
                            alt="{{ $product->name }}"
                            width="160"
                            height="160"
                            style="object-fit:cover;border-radius:10px;"
                        >
                    @else
                        <p class="text-muted">
                            Belum ada foto produk.
                        </p>
                    @endif
                </div>

                <label class="form-label">Ganti Foto Produk</label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-4">
                <label class="form-label">Status Produk</label>

                <select name="status" class="form-select" required>

                    <option value="active"
                        {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive"
                        {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Produk
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
