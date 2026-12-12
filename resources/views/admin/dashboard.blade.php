@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard</h3>
    <p class="text-secondary mb-0">
        Selamat datang di panel administrator SAGATA GADGET.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary-subtle text-primary">
                <i class="bi bi-phone"></i>
            </div>
            <div class="stat-number">{{ $totalProducts }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-success-subtle text-success">
                <i class="bi bi-newspaper"></i>
            </div>
            <div class="stat-number">{{ $totalArticles }}</div>
            <div class="stat-label">Total Artikel</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning-subtle text-warning">
                <i class="bi bi-images"></i>
            </div>
            <div class="stat-number">{{ $totalGalleries }}</div>
            <div class="stat-label">Total Galeri</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-info-subtle text-info">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-number">{{ $totalProfiles }}</div>
            <div class="stat-label">Profil Perusahaan</div>
        </div>
    </div>

</div>

<div class="row g-4 mt-2">

    <div class="col-lg-8">
        <div class="content-card">
            <h5 class="fw-bold mb-2">Selamat Datang!</h5>

            <p class="text-secondary mb-4">
                Ini adalah pusat pengelolaan website SAGATA GADGET.
                Kamu dapat mengatur informasi perusahaan, produk,
                artikel, dan galeri melalui menu navigasi.
            </p>

            <div class="p-3 rounded-3 bg-light">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-shield-check text-success fs-2"></i>
                    <div>
                        <div class="fw-semibold">
                            Sistem Administrator Aktif
                        </div>
                        <small class="text-secondary">
                            Halaman ini dilindungi oleh Middleware Laravel.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-card">
            <h5 class="fw-bold mb-3">Informasi Admin</h5>

            <p class="text-secondary small mb-1">
                Nama Administrator
            </p>
            <p class="fw-semibold">
                {{ session('admin_name') }}
            </p>

            <hr>

            <p class="text-secondary small mb-1">
                Email Administrator
            </p>
            <p class="fw-semibold">
                {{ session('admin_email') }}
            </p>

            <hr>

            <p class="text-secondary small mb-1">
                Nama Website
            </p>
            <p class="fw-semibold mb-0">
                SAGATA GADGET
            </p>
        </div>
    </div>

</div>

@endsection
