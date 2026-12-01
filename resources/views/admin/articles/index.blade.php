@extends('admin.layouts.app')

@section('title', 'Artikel')
@section('page-title', 'Artikel')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4>Data Artikel dan Berita</h4>
        <p class="text-muted mb-0">
            Kelola artikel dan informasi seputar sangkar burung.
        </p>
    </div>

    <a href="{{ route('admin.articles.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Artikel
    </a>
</div>

<div class="card content-card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Status</th>
                        <th>Tanggal Publikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>{{ $articles->firstItem() + $loop->index }}</td>

                            <td>
                                @if($article->image)
                                    <img
                                        src="{{ asset('storage/'.$article->image) }}"
                                        alt="{{ $article->title }}"
                                        width="65"
                                        height="65"
                                        style="object-fit:cover;border-radius:8px;"
                                    >
                                @else
                                    <span class="text-muted small">
                                        Tidak ada gambar
                                    </span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $article->title }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $article->slug }}
                                </small>
                            </td>

                            <td>
                                @if($article->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>

                            <td>
                                {{ $article->published_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.articles.edit', $article->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form
                                    action="{{ route('admin.articles.destroy', $article->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus artikel ini?')"
                                >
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
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $articles->links() }}

    </div>
</div>

@endsection
