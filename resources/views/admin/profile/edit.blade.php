@extends('admin.layouts.app')

@section('title', 'Profil Toko')
@section('page-title', 'Profil Toko')

@section('content')

<div class="mb-4">
    <h4>Profil Toko Dewa Sangkar</h4>
    <p class="text-muted">
        Kelola identitas dan informasi usaha Toko Dewa Sangkar.
    </p>
</div>

@if(!$profile)
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Profil Toko belum tersedia.
        Silakan isi formulir berikut untuk membuat profil baru.
    </div>
@endif

<div class="card content-card">
    <div class="card-body p-4">

        <form action="{{ route('admin.profile.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <h5 class="mb-3">Informasi Utama Toko</h5>

            <div class="mb-3">
                <label class="form-label">Nama Toko</label>
                <input type="text"
                       name="shop_name"
                       class="form-control"
                       value="{{ old('shop_name', $profile?->shop_name ?? 'Toko Dewa Sangkar') }}"
                       maxlength="255"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tagline</label>
                <input type="text"
                       name="tagline"
                       class="form-control"
                       value="{{ old('tagline', $profile?->tagline) }}"
                       placeholder="Contoh: Pilihan Sangkar Berkualitas untuk Pecinta Burung">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Toko</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Ceritakan tentang Toko Dewa Sangkar...">{{ old('description', $profile?->description) }}</textarea>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Visi dan Misi</h5>

            <div class="mb-3">
                <label class="form-label">Visi</label>
                <textarea name="vision"
                          class="form-control"
                          rows="3">{{ old('vision', $profile?->vision) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Misi</label>
                <textarea name="mission"
                          class="form-control"
                          rows="4">{{ old('mission', $profile?->mission) }}</textarea>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Informasi Kontak</h5>

            <div class="mb-3">
                <label class="form-label">Alamat Toko</label>
                <textarea name="address"
                          class="form-control"
                          rows="3">{{ old('address', $profile?->address) }}</textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $profile?->phone) }}"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text"
                           name="whatsapp"
                           class="form-control"
                           value="{{ old('whatsapp', $profile?->whatsapp) }}"
                           placeholder="628xxxxxxxxxx">
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $profile?->email) }}"
                       placeholder="email@contoh.com">
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Logo dan Gambar Utama</h5>

            <div class="mb-3">
                <label class="form-label">Logo Toko Saat Ini</label>

                <div class="mb-2">
                    @if($profile?->logo)
                        <img src="{{ asset('storage/'.$profile->logo) }}"
                             alt="Logo Toko"
                             width="120"
                             height="120"
                             style="object-fit:contain;border-radius:8px;">
                    @else
                        <p class="text-muted">Belum ada logo toko.</p>
                    @endif
                </div>

                <label class="form-label">Upload Logo Baru</label>
                <input type="file"
                       name="logo"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Utama Saat Ini</label>

                <div class="mb-2">
                    @if($profile?->hero_image)
                        <img src="{{ asset('storage/'.$profile->hero_image) }}"
                             alt="Gambar Utama Toko"
                             width="220"
                             height="140"
                             style="object-fit:cover;border-radius:8px;">
                    @else
                        <p class="text-muted">Belum ada gambar utama.</p>
                    @endif
                </div>

                <label class="form-label">Upload Gambar Utama Baru</label>
                <input type="file"
                       name="hero_image"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Media Sosial</h5>

            <div class="mb-3">
                <label class="form-label">Instagram</label>
                <input type="text"
                       name="instagram"
                       class="form-control"
                       value="{{ old('instagram', $profile?->instagram) }}"
                       placeholder="https://instagram.com/username">
            </div>

            <div class="mb-4">
                <label class="form-label">Facebook</label>
                <input type="text"
                       name="facebook"
                       class="form-control"
                       value="{{ old('facebook', $profile?->facebook) }}"
                       placeholder="https://facebook.com/username">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                {{ $profile ? 'Simpan Perubahan' : 'Buat Profil Toko' }}
            </button>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-secondary">
                Kembali ke Dashboard
            </a>

        </form>

        {{-- Fitur Delete Profil Toko --}}

        @if($profile)

            <hr class="my-4">

            <div class="border border-danger rounded p-3">

                <h5 class="text-danger mb-2">
                    <i class="bi bi-trash"></i>
                    Hapus Profil Toko
                </h5>

                <p class="text-muted mb-3">
                    Menghapus seluruh informasi profil,
                    logo, dan gambar utama toko.
                    Profil dapat dibuat kembali setelah dihapus.
                    Produk, kategori, artikel, dan galeri
                    tidak ikut terhapus.
                </p>

                <form action="{{ route('admin.profile.destroy') }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus Profil Toko? Data profil dan gambarnya akan dihapus secara permanen.');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i>
                        Hapus Profil Toko
                    </button>

                </form>

            </div>

        @endif

    </div>
</div>

@endsection
