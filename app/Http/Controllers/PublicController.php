<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Product;
use App\Models\Article;
use App\Models\Gallery;

class PublicController extends Controller
{
    // Halaman Home
    public function index()
    {
        $profile = Profile::first();

        $products = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        $articles = Article::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $galleries = Gallery::where('status', 'active')
            ->orderBy('sort_order')
            ->latest()
            ->take(8)
            ->get();

        return view('public.home', compact(
            'profile',
            'products',
            'articles',
            'galleries'
        ));
    }

    // Halaman Tentang Kami
    public function about()
    {
        $profile = Profile::first();

        return view('public.about', compact('profile'));
    }

    // Halaman daftar Produk
    public function products()
    {
        $profile = Profile::first();

        $products = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        return view('public.products', compact(
            'profile',
            'products'
        ));
    }

    // Halaman detail Produk
    public function productDetail($slug)
    {
        $profile = Profile::first();

        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        return view('public.product-detail', compact(
            'profile',
            'product'
        ));
    }

    // Halaman daftar Artikel
    public function articles()
    {
        $profile = Profile::first();

        $articles = Article::where('status', 'published')
            ->latest()
            ->paginate(9);

        return view('public.articles.index', compact(
            'profile',
            'articles'
        ));
    }

    // Halaman detail Artikel
    public function articleDetail($slug)
    {
        $profile = Profile::first();

        $article = Article::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('public.article-detail', compact(
            'profile',
            'article'
        ));
    }

    // Halaman Galeri
    public function galleries()
    {
        $profile = Profile::first();

        $galleries = Gallery::where('status', 'active')
            ->orderBy('sort_order')
            ->paginate(12);

        return view('public.galleries', compact(
            'profile',
            'galleries'
        ));
    }

    // Halaman Kontak
    public function contact()
    {
        $profile = Profile::first();

        return view('public.contact', compact('profile'));
    }
}
