<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\PublicArticleController;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/login');
});

// HOME PUBLIK
Route::get('/home', [HomeController::class, 'index'])
    ->name('home');

    Route::get('/produk/{id}', [PublicProductController::class, 'show'])
    ->name('public.products.show');
    
    Route::get('/artikel/{slug}', [PublicArticleController::class, 'show'])
    ->name('public.articles.show');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ROUTE ADMIN
Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Profil Perusahaan
        Route::resource('company-profiles', CompanyProfileController::class)
            ->except(['show']);

        // Produk
        Route::resource('products', ProductController::class)
            ->except(['show']);

        // Artikel
        Route::resource('articles', ArticleController::class)
            ->except(['show']);

        // Galeri
        Route::resource('galleries', GalleryController::class)
            ->except(['show']);

        // Laporan
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/download', [ReportController::class, 'download'])
            ->name('reports.download');

    });
