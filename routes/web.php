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

// Memeriksa kondisi storage
Route::get('/__storage-check', function () {

    $diskRoot = config('filesystems.disks.public.root');
    $publicStorage = public_path('storage');

    $disk = Storage::disk('public');
    $files = $disk->files('products');

    return response()->json([

        'base_path' => base_path(),
        'storage_path' => storage_path(),
        'public_path' => public_path(),

        'public_disk_root' => $diskRoot,
        'public_disk_root_realpath' => realpath($diskRoot) ?: null,

        'disk_root_exists' => is_dir($diskRoot),
        'disk_root_readable' => is_readable($diskRoot),
        'disk_root_writable' => is_writable($diskRoot),

        'disk_root_contents' => is_dir($diskRoot)
            ? array_values(array_diff(scandir($diskRoot), ['.', '..']))
            : [],

        'products_folder_exists' => is_dir($diskRoot . '/products'),

        'product_count' => count($files),
        'first_product' => $files[0] ?? null,

        'public_storage_is_link' => is_link($publicStorage),

        'public_storage_link_target' => is_link($publicStorage)
            ? readlink($publicStorage)
            : null,

        'public_storage_path_exists' => file_exists($publicStorage),

    ]);
});


// ======================================================
// STORAGE FIX
// ======================================================

// Membuat symbolic link public/storage
Route::get('/__storage-fix', function () {

    $target = storage_path('app/public');
    $link = public_path('storage');

    if (!is_dir($target)) {
        return response()->json([
            'success' => false,
            'message' => 'Target storage directory tidak ditemukan.',
            'target' => $target,
        ], 500);
    }

    if (is_link($link)) {

        return response()->json([
            'success' => true,
            'message' => 'Symbolic link sudah tersedia.',
            'link' => $link,
            'target' => readlink($link),
        ]);
    }

    if (file_exists($link)) {

        return response()->json([
            'success' => false,
            'message' => 'Path public/storage sudah ada dan bukan symbolic link.',
            'link' => $link,
        ], 409);
    }

    $created = @symlink($target, $link);

    return response()->json([
        'success' => $created && is_link($link),
        'message' => $created
            ? 'Symbolic link berhasil dibuat.'
            : 'Gagal membuat symbolic link. Periksa dukungan symlink pada server.',
        'link' => $link,
        'target' => is_link($link) ? readlink($link) : null,
    ], $created ? 200 : 500);

});
