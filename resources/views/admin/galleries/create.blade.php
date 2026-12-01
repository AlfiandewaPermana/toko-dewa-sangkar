@extends('admin.layouts.app')

@section('title', 'Tambah Galeri')
@section('page-title', 'Tambah Galeri')

@section('content')

<div class="mb-4">
    <h4>Tambah Foto Galeri</h4>
    <p class="text-muted">
        Tambahkan foto produk atau dokumentasi Toko Dewa Sangkar.
    </p>
</div>

<div class="card content-card">
    <div class="card-body p-4">

        <form action="{{ route('admin.galleries.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Foto</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Sangkar Murai Batu Premium"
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
                    placeholder="Deskripsi foto..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Foto</label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Urutan Tampilan</label>

                <input
                    type="number"
                    name="sort_order"
                    class="form-control"
                    value="{{ old('sort_order', 0) }}"
                    min="0"
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>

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
                <i class="bi bi-save"></i> Simpan Foto
            </button>

            <a href="{{ route('admin.galleries.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
