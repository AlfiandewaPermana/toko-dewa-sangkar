@extends('admin.layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="mb-4">
    <h4>Edit Kategori Produk</h4>
    <p class="text-muted">
        Perbarui informasi kategori sangkar.
    </p>
</div>

<div class="card content-card">

    <div class="card-body p-4">

        <form action="{{ route('admin.categories.update', $category->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $category->name) }}"
                       maxlength="255"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>

                <select name="status" class="form-select" required>

                    <option value="active"
                        {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive"
                        {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Kategori
            </button>

            <a href="{{ route('admin.categories.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
