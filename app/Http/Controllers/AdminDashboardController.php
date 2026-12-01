<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Article;
use App\Models\Gallery;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalKategori = Category::count();
        $totalArtikel = Article::count();
        $totalGaleri = Gallery::count();

        $produkTerbaru = Product::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalArtikel',
            'totalGaleri',
            'produkTerbaru'
        ));
    }
}
