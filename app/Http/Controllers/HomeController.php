<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;

class HomeController extends Controller
{
    public function index()
    {
        $company = CompanyProfile::first();

        $products = Product::where('status', 'Tersedia')
            ->latest()
            ->take(4)
            ->get();

        $articles = Article::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $galleries = Gallery::latest()
            ->take(6)
            ->get();

        return view('home', compact(
            'company',
            'products',
            'articles',
            'galleries'
        ));
    }
}
