<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    // Mencetak laporan seluruh produk
    public function products()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView(
            'admin.reports.products-pdf',
            compact('products')
        );

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-produk-toko-dewa-sangkar.pdf');
    }
}
