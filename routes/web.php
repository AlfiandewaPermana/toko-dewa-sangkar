<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;


// ======================================================
// HALAMAN PUBLIK TOKO DEWA SANGKAR
// ======================================================

// Home
Route::get('/', [PublicController::class, 'index'])
    ->name('home');

// Tentang Kami
Route::get('/tentang', [PublicController::class, 'about'])
    ->name('public.about');

// Produk
Route::get('/produk', [PublicController::class, 'products'])
    ->name('public.products');

// Detail Produk
Route::get('/produk/{slug}', [PublicController::class, 'productDetail'])
    ->name('public.products.detail');

// Artikel
Route::get('/artikel', [PublicController::class, 'articles'])
    ->name('public.articles');

// Detail Artikel
Route::get('/artikel/{slug}', [PublicController::class, 'articleDetail'])
    ->name('public.articles.detail');

// Galeri
Route::get('/galeri', [PublicController::class, 'galleries'])
    ->name('public.galleries');

// Kontak
Route::get('/kontak', [PublicController::class, 'contact'])
    ->name('public.contact');


// ======================================================
// PUBLIC IMAGE STORAGE
// ======================================================

// Menampilkan gambar langsung dari disk public
// Mendukung penyimpanan lokal dan persistent storage Wasmer

Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {

    $disk = Storage::disk('public');

    $path = $folder . '/' . $filename;

    // Memastikan format gambar didukung
    $extension = strtolower(
        pathinfo($filename, PATHINFO_EXTENSION)
    );

    $mimeType = match ($extension) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        default => abort(404),
    };

    // Memastikan file tersedia
    abort_unless($disk->exists($path), 404);

    // Membaca gambar dari penyimpanan
    $contents = $disk->get($path);

    abort_if($contents === null, 404);

    // Mengirim gambar ke browser
    return response($contents, 200, [
        'Content-Type' => $mimeType,
        'X-Content-Type-Options' => 'nosniff',
    ]);

})->where([
    'folder' => 'products|articles|galleries|profiles',
    'filename' => '[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)',
])->name('storage.image');


// ======================================================
// LOGIN ADMINISTRATOR
// ======================================================

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');


// ======================================================
// HALAMAN ADMINISTRATOR
// ======================================================

Route::middleware('admin')->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    // Profil Toko
    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])
        ->name('admin.profile.edit');

    Route::put('/admin/profile', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');

    // Laporan Produk
    Route::get('/admin/reports/products', [AdminReportController::class, 'products'])
        ->name('admin.reports.products');

    // Kategori
    Route::resource('/admin/categories', AdminCategoryController::class)
        ->except(['show'])
        ->names('admin.categories');

    // Produk
    Route::resource('/admin/products', AdminProductController::class)
        ->except(['show'])
        ->names('admin.products');

    // Artikel
    Route::resource('/admin/articles', AdminArticleController::class)
        ->except(['show'])
        ->names('admin.articles');

    // Galeri
    Route::resource('/admin/galleries', AdminGalleryController::class)
        ->except(['show'])
        ->names('admin.galleries');

});


// ======================================================
// STORAGE DIAGNOSTIC
// ======================================================

// Pemeriksaan storage khusus administrator

Route::get('/__storage-check', function () {

    $disk = Storage::disk('public');

    $diskRoot = config('filesystems.disks.public.root');

    $publicStorage = public_path('storage');

    $products = $disk->files('products');
    $articles = $disk->files('articles');
    $galleries = $disk->files('galleries');
    $profiles = $disk->files('profiles');

    return response()->json([

        'base_path' => base_path(),

        'storage_path' => storage_path(),

        'public_path' => public_path(),

        'public_disk_root' => $diskRoot,

        'public_disk_root_realpath' =>
            realpath($diskRoot) ?: null,

        'disk_root_exists' =>
            is_dir($diskRoot),

        'disk_root_readable' =>
            is_readable($diskRoot),

        'disk_root_writable' =>
            is_writable($diskRoot),

        'disk_root_contents' => is_dir($diskRoot)
            ? array_values(
                array_diff(scandir($diskRoot), ['.', '..'])
            )
            : [],

        'products_folder_exists' =>
            is_dir($diskRoot . '/products'),

        'product_count' => count($products),

        'article_count' => count($articles),

        'gallery_count' => count($galleries),

        'profile_count' => count($profiles),

        'total_images' =>
            count($products) +
            count($articles) +
            count($galleries) +
            count($profiles),

        'first_product' =>
            $products[0] ?? null,

        'public_storage_is_link' =>
            is_link($publicStorage),

        'public_storage_link_target' =>
            is_link($publicStorage)
                ? readlink($publicStorage)
                : null,

        'public_storage_path_exists' =>
            file_exists($publicStorage),

    ], 200, [], JSON_PRETTY_PRINT);

})->middleware('admin');
