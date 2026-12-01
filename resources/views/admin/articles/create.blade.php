@extends('admin.layouts.app')

@section('title', 'Tambah Artikel')
@section('page-title', 'Tambah Artikel')

@section('content')

<div class="mb-4">
    <h4>Tambah Artikel</h4>
    <p class="text-muted">
        Buat artikel atau informasi terbaru Toko Dewa Sangkar.
    </p>
</div>

<div class="card content-card">
    <div class="card-body p-4">

        <form action="{{ route('admin.articles.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Tips Merawat Sangkar Burung"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan Artikel</label>
                <textarea
                    name="excerpt"
                    class="form-control"
                    rows="2"
                    maxlength="255"
                    placeholder="Tuliskan ringkasan singkat artikel..."
                >{{ old('excerpt') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea
                    name="content"
                    class="form-control"
                    rows="8"
                    placeholder="Tuliskan isi artikel secara lengkap..."
                    required
                >{{ old('content') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Artikel</label>
                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Artikel</label>

                <select name="status" class="form-select" required>
                    <option value="draft"
                        {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="published"
                        {{ old('status') == 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Tanggal Publikasi</label>
                <input
                    type="datetime-local"
                    name="published_at"
                    class="form-control"
                    value="{{ old('published_at') }}"
                >
                <small class="text-muted">
                    Kosongkan apabila belum menentukan tanggal publikasi.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Artikel
            </button>

            <a href="{{ route('admin.articles.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
