@extends('admin.layouts.app')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')

@section('content')

<div class="mb-4">
    <h4>Edit Artikel</h4>
    <p class="text-muted">
        Perbarui informasi artikel Toko Dewa Sangkar.
    </p>
</div>

<div class="card content-card">
    <div class="card-body p-4">

        <form
            action="{{ route('admin.articles.update', $article->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $article->title) }}"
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
                >{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea
                    name="content"
                    class="form-control"
                    rows="8"
                    required
                >{{ old('content', $article->content) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label>

                <div class="mb-3">
                    @if($article->image)
                        <img
                            src="{{ asset('storage/'.$article->image) }}"
                            alt="{{ $article->title }}"
                            width="160"
                            height="120"
                            style="object-fit:cover;border-radius:10px;"
                        >
                    @else
                        <p class="text-muted">Belum ada gambar artikel.</p>
                    @endif
                </div>

                <label class="form-label">Ganti Gambar Artikel</label>
                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Artikel</label>

                <select name="status" class="form-select" required>
                    <option value="draft"
                        {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="published"
                        {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>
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
                    value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Artikel
            </button>

            <a href="{{ route('admin.articles.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
