<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalArticles' => Article::count(),
            'totalGalleries' => Gallery::count(),
            'totalProfiles' => CompanyProfile::count(),
        ]);
    }
}
