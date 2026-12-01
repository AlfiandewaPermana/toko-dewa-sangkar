@extends('admin.layouts.app')

@section('title', 'Edit Galeri')
@section('page-title', 'Edit Galeri')

@section('content')

<div class="mb-4">
    <h4>Edit Foto Galeri</h4>
    <p class="text-muted">
        Perbarui informasi dan foto galeri.
    </p>
</div>

<div class="card content-card">
    <div class="card-body p-4">

        <form
            action="{{ route('admin.galleries.update', $gallery->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Foto</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $gallery->title) }}"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                >{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Saat Ini</label>

                <div class="mb-3">
                    <img
                        src="{{ asset('storage/'.$gallery->image) }}"
                        alt="{{ $gallery->title }}"
                        width="180"
                        height="150"
                        style="object-fit:cover;border-radius:10px;"
                    >
                </div>

                <label class="form-label">Ganti Foto</label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                    Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Urutan Tampilan</label>

                <input
                    type="number"
                    name="sort_order"
                    class="form-control"
                    value="{{ old('sort_order', $gallery->sort_order) }}"
                    min="0"
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>

                <select name="status" class="form-select" required>
                    <option value="active"
                        {{ old('status', $gallery->status) == 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive"
                        {{ old('status', $gallery->status) == 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Foto
            </button>

            <a href="{{ route('admin.galleries.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
