<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        $totalProduk = Product::count();
        $totalStok = Product::sum('stock');

        return view('admin.reports.index', compact(
            'products',
            'totalProduk',
            'totalStok'
        ));
    }

    public function download()
    {
        $products = Product::latest()->get();

        $totalProduk = Product::count();
        $totalStok = Product::sum('stock');

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'products',
            'totalProduk',
            'totalStok'
        ));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-sagata-gadget.pdf');
    }
}
