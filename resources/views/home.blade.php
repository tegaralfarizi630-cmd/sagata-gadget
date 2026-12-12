<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SAGATA GADGET - Toko Gadget Modern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .navbar-brand {
            font-weight: 800;
            color: #14243a;
            letter-spacing: 1px;
        }

        .navbar-brand span {
            color: #2563eb;
        }

        .nav-link {
            color: #475569;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .hero {
            padding: 100px 0;
            background: linear-gradient(120deg, #14243a, #2563eb);
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 800;
        }

        .hero p {
            color: #dbeafe;
            font-size: 17px;
            line-height: 1.8;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.15);
            padding: 8px 15px;
            border-radius: 30px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .section-title {
            font-weight: 800;
            color: #14243a;
        }

        .section-subtitle {
            color: #64748b;
        }

        .product-card,
        .article-card,
        .gallery-card {
            background: white;
            border: 1px solid #edf0f4;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            transition: .25s;
        }

        .product-card:hover,
        .article-card:hover,
        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15,23,42,.09);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #e2e8f0;
        }

        .article-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #e2e8f0;
        }

        .gallery-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
        }

        .product-name {
            color: #14243a;
            text-decoration: none;
            font-weight: 700;
        }

        .product-name:hover {
            color: #2563eb;
        }

        .price {
            color: #2563eb;
            font-weight: 800;
            font-size: 18px;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .about-section {
            background: white;
        }

        .about-box {
            background: #f1f5f9;
            padding: 35px;
            border-radius: 15px;
        }

        footer {
            background: #14243a;
            color: #cbd5e1;
            padding: 35px 0;
        }

        footer h5 {
            color: white;
            font-weight: 800;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 65px 0;
            }

            .hero h1 {
                font-size: 34px;
            }
        }
    </style>

@php
    $siteName = $company->company_name ?? 'SAGATA GADGET';
    $siteDescription = $company->description
        ?? 'SAGATA GADGET menyediakan berbagai pilihan gadget dan aksesoris teknologi berkualitas.';
@endphp

<title>{{ $siteName }} - Toko Gadget Terpercaya</title>

<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($siteDescription), 155) }}">

<meta name="keywords" content="SAGATA GADGET, toko gadget, smartphone, laptop, aksesoris gadget">

<meta name="author" content="{{ $siteName }}">

<meta name="robots" content="index, follow">

<meta property="og:title" content="{{ $siteName }} - Toko Gadget">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($siteDescription), 155) }}">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ $company && $company->logo ? asset('storage/' . $company->logo) : '' }}">
<meta property="og:url" content="{{ route('home') }}">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        
<a class="navbar-brand d-flex align-items-center gap-2 fw-bold"
   href="{{ route('home') }}">

    
@if(!empty($company->logo))
    <img src="{{ asset('storage/' . $company->logo) }}"
         alt="Logo SAGATA GADGET"
         style="width:65px; height:65px; object-fit:contain;">
@else
    <i class="bi bi-phone-fill text-primary fs-2"></i>
@endif

    <span>
        {{ $company->company_name ?? 'SAGATA GADGET' }}
    </span>
</a>


        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#artikel">Artikel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#galeri">Galeri</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<!-- HERO -->
<section class="hero" id="beranda">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">

                <div class="hero-label">
                    <i class="bi bi-stars"></i>
                    Welcome to SAGATA GADGET
                </div>

                <h1>
                    Temukan Gadget Terbaik untuk Kebutuhanmu
                </h1>

                <p class="mt-4">
                    {{ $company->tagline ?? 'Solusi gadget modern untuk mendukung aktivitas dan gaya hidup digital Anda.' }}
                </p>

                <a href="#produk" class="btn btn-light mt-3 px-4 py-3 fw-semibold">
                    Jelajahi Produk
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <i class="bi bi-phone display-1"></i>
                <i class="bi bi-laptop display-1 ms-3"></i>
            </div>

        </div>
    </div>
</section>


<!-- TENTANG KAMI -->
<section class="about-section py-5" id="tentang">
    <div class="container py-4">

        <div class="row align-items-center">

            <div class="col-lg-5 mb-4">
                <div class="about-box text-center p-4 rounded-4 shadow-sm"
                     style="background:#f1f5f9; min-height:350px; display:flex; flex-direction:column; justify-content:center; align-items:center;">

                    @if($company && $company->logo)
                        <img src="{{ asset('storage/' . $company->logo) }}"
                             alt="Logo SAGATA GADGET"
                             style="width:220px; height:220px; object-fit:contain; margin-bottom:15px;">
                    @else
                        <i class="bi bi-shop display-1 text-primary"></i>
                    @endif

                    <h3 class="fw-bold mt-2">
                        {{ $company->company_name ?? 'SAGATA GADGET' }}
                    </h3>

                    <p class="text-secondary mb-0">
                        {{ $company->tagline ?? 'Your Digital Lifestyle Partner' }}
                    </p>

                </div>
            </div>

            <div class="col-lg-7">
                <h6 class="text-primary fw-bold">TENTANG KAMI</h6>

                <h2 class="section-title mb-3">
                    Mengenal {{ $company->company_name ?? 'SAGATA GADGET' }}
                </h2>

                <p class="text-secondary">
                    {{ $company->description ?? 'SAGATA GADGET hadir untuk menyediakan berbagai pilihan gadget dan aksesoris teknologi yang mendukung kebutuhan digital masyarakat.' }}
                </p>

                @if($company && $company->address)
                    <p class="text-secondary">
                        <i class="bi bi-geo-alt-fill text-primary"></i>
                        {{ $company->address }}
                    </p>
                @endif
            </div>

        </div>

    </div>
</section>




<!-- PRODUK -->
<section class="py-5" id="produk">
    <div class="container py-4">

        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold">KOLEKSI KAMI</h6>
            <h2 class="section-title">Produk Gadget</h2>
            <p class="section-subtitle">
                Temukan pilihan gadget untuk kebutuhan sehari-hari.
            </p>
        </div>

        <!-- PENCARIAN PRODUK -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-primary"></i>
                    </span>

                    <input type="text"
                           id="searchProduct"
                           class="form-control"
                           placeholder="Cari nama gadget atau kategori...">
                </div>
            </div>
        </div>

        <!-- FILTER KATEGORI -->
        <div class="text-center mb-4">
            <button class="btn btn-primary btn-sm category-filter active m-1"
                    data-category="all">
                Semua
            </button>

            @foreach($products->pluck('category')->unique() as $category)
                <button class="btn btn-outline-primary btn-sm category-filter m-1"
                        data-category="{{ strtolower($category) }}">
                    {{ $category }}
                </button>
            @endforeach
        </div>

        <!-- DAFTAR PRODUK -->
        <div class="row g-4" id="productList">

            @forelse($products as $product)

                <div class="col-md-6 col-lg-3 product-item"
                     data-search="{{ strtolower($product->name . ' ' . $product->category) }}"
                     data-category="{{ strtolower($product->category) }}">

                    <div class="product-card">

                        <a href="{{ route('public.products.show', $product->id) }}">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="product-image"
                                     alt="{{ $product->name }}">
                            @else
                                <div class="product-image d-flex align-items-center justify-content-center">
                                    <i class="bi bi-phone display-1 text-secondary"></i>
                                </div>
                            @endif
                        </a>

                        <div class="card-body">

                            <small class="text-primary fw-semibold">
                                {{ $product->category }}
                            </small>

                            <a href="{{ route('public.products.show', $product->id) }}"
                               class="product-name d-block mt-2">
                                {{ $product->name }}
                            </a>

                            <p class="text-secondary small mt-2">
                                {{ \Illuminate\Support\Str::limit($product->description, 75) }}
                            </p>

                            <div class="price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('public.products.show', $product->id) }}"
                               class="btn btn-outline-primary btn-sm mt-3 w-100">
                                Selengkapnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12 text-center text-secondary">
                    Belum ada produk yang ditampilkan.
                </div>

            @endforelse

            <div class="col-12 text-center text-secondary d-none"
                 id="noProduct">
                Produk yang kamu cari tidak ditemukan.
            </div>

        </div>
    </div>
</section>

<!-- SCRIPT PENCARIAN DAN FILTER -->
<script>
    const searchProduct = document.getElementById('searchProduct');
    const productItems = document.querySelectorAll('.product-item');
    const categoryButtons = document.querySelectorAll('.category-filter');
    const noProduct = document.getElementById('noProduct');

    let selectedCategory = 'all';

    function filterProducts() {
        const keyword = searchProduct.value.toLowerCase().trim();
        let found = 0;

        productItems.forEach(function(product) {
            const name = product.dataset.search;
            const category = product.dataset.category;

            const matchSearch = name.includes(keyword);
            const matchCategory =
                selectedCategory === 'all' ||
                category === selectedCategory;

            if (matchSearch && matchCategory) {
                product.classList.remove('d-none');
                found++;
            } else {
                product.classList.add('d-none');
            }
        });

        noProduct.classList.toggle(
            'd-none',
            found > 0 || productItems.length === 0
        );
    }

    searchProduct.addEventListener('input', filterProducts);

    categoryButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            selectedCategory = this.dataset.category;

            categoryButtons.forEach(function(item) {
                item.classList.remove('btn-primary', 'active');
                item.classList.add('btn-outline-primary');
            });

            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary', 'active');

            filterProducts();
        });
    });
</script>



<!-- ARTIKEL -->
<section class="py-5 bg-white" id="artikel">
    <div class="container py-4">

        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold">INFORMASI TEKNOLOGI</h6>
            <h2 class="section-title">Artikel & Berita Terbaru</h2>
            <p class="section-subtitle">
                Informasi menarik seputar dunia gadget dan teknologi.
            </p>
        </div>

        
<!-- ARTIKEL -->
<section class="py-5 bg-white" id="artikel">
    <div class="container py-4">

        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold">INFORMASI TEKNOLOGI</h6>
            <h2 class="section-title">Artikel & Berita Terbaru</h2>
            <p class="section-subtitle">
                Informasi menarik seputar dunia gadget dan teknologi.
            </p>
        </div>

        <div class="row g-4">

            @forelse($articles as $article)

                <div class="col-md-4">
                    <div class="article-card">

                        <a href="{{ route('public.articles.show', $article->slug) }}">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     class="article-image"
                                     alt="{{ $article->title }}">
                            @else
                                <div class="article-image d-flex align-items-center justify-content-center">
                                    <i class="bi bi-newspaper display-2 text-secondary"></i>
                                </div>
                            @endif
                        </a>

                        <div class="card-body">

                            <h5 class="fw-bold">
                                {{ $article->title }}
                            </h5>

                            <p class="text-secondary small">
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 110) }}
                            </p>

                            <a href="{{ route('public.articles.show', $article->slug) }}"
                               class="btn btn-outline-primary btn-sm w-100 mt-2">
                                Selengkapnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center text-secondary">
                    Belum ada artikel yang diterbitkan.
                </div>

            @endforelse

        </div>

    </div>
</section>




<!-- GALLERY -->
<section class="py-5 bg-light" id="galeri">
    <div class="container py-4">

        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold">GALERI KAMI</h6>
            <h2 class="section-title">Galeri SAGATA GADGET</h2>
            <p class="section-subtitle">
                Lihat berbagai koleksi gadget pilihan kami.
            </p>
        </div>

        <div class="row g-4">
            @forelse($galleries as $gallery)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">

                        <img
                            src="{{ asset('storage/' . $gallery->image) }}"
                            class="w-100"
                            style="height:250px; object-fit:cover; cursor:pointer;"
                            alt="{{ $gallery->title }}"
                            onclick="openGallery(this)"
                            data-image="{{ asset('storage/' . $gallery->image) }}"
                            data-title="{{ $gallery->title }}"
                            data-description="{{ $gallery->description }}"
                        >

                        <div class="card-body">
                            <h5 class="fw-bold">{{ $gallery->title }}</h5>
                            <p class="text-muted mb-0">
                                {{ $gallery->description }}
                            </p>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada foto galeri.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- MODAL GALERI -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="galleryTitle">
                    Galeri SAGATA GADGET
                </h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center p-3">
                <img id="galleryPreview"
                    src=""
                    class="img-fluid rounded"
                    style="max-height:450px; object-fit:contain;">

                <p id="galleryDescription"
                    class="text-muted mt-3"></p>

                <small class="text-muted" id="galleryCounter"></small>
            </div>

            <div class="modal-footer justify-content-between">
                <button class="btn btn-outline-primary"
                    onclick="changeGallery(-1)">
                    Sebelumnya
                </button>

                <button class="btn btn-primary"
                    onclick="changeGallery(1)">
                    Berikutnya
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    let galleryItems = [];
    let currentGallery = 0;

    function openGallery(element) {
        galleryItems = Array.from(
            document.querySelectorAll('#galeri img[data-image]')
        );

        currentGallery = galleryItems.indexOf(element);
        showGalleryImage();

        const modal = new bootstrap.Modal(
            document.getElementById('galleryModal')
        );

        modal.show();
    }

    function showGalleryImage() {
        const item = galleryItems[currentGallery];

        document.getElementById('galleryPreview').src =
            item.dataset.image;

        document.getElementById('galleryTitle').textContent =
            item.dataset.title;

        document.getElementById('galleryDescription').textContent =
            item.dataset.description || '';

        document.getElementById('galleryCounter').textContent =
            (currentGallery + 1) + ' dari ' + galleryItems.length;
    }

    function changeGallery(direction) {
        if (galleryItems.length === 0) return;

        currentGallery += direction;

        if (currentGallery >= galleryItems.length) {
            currentGallery = 0;
        }

        if (currentGallery < 0) {
            currentGallery = galleryItems.length - 1;
        }

        showGalleryImage();
    }
</script>




<!-- FOOTER -->
@php
    $phone = preg_replace('/\D/', '', $company->phone ?? '085776255919');

    if (str_starts_with($phone, '0')) {
        $phone = '62' . substr($phone, 1);
    }
@endphp

<footer class="text-white pt-5 pb-3" style="background:#101827;" id="kontak">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <h4 class="fw-bold text-primary">
                    {{ $company->company_name ?? 'SAGATA GADGET' }}
                </h4>

                <p class="text-light">
                    {{ $company->description ?? 'Temukan berbagai pilihan gadget berkualitas untuk kebutuhan sehari-hari.' }}
                </p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Navigasi</h5>

                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="#home" class="text-light text-decoration-none">Beranda</a>
                    </li>
                    <li class="mb-2">
                        <a href="#produk" class="text-light text-decoration-none">Produk</a>
                    </li>
                    <li class="mb-2">
                        <a href="#artikel" class="text-light text-decoration-none">Artikel</a>
                    </li>
                    <li class="mb-2">
                        <a href="#galeri" class="text-light text-decoration-none">Galeri</a>
                    </li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Hubungi Kami</h5>

                @if(!empty($company->address))
                    <p class="text-light">
                        <i class="bi bi-geo-alt me-2"></i>
                        {{ $company->address }}
                    </p>
                @endif

                @if(!empty($company->phone))
                    <p class="text-light">
                        <i class="bi bi-whatsapp me-2"></i>
                        {{ $company->phone }}
                    </p>
                @endif

                @if(!empty($company->email))
                    <p class="text-light">
                        <i class="bi bi-envelope me-2"></i>
                        {{ $company->email }}
                    </p>
                @endif

                <a href="https://wa.me/{{ $phone }}"
                   target="_blank"
                   class="btn btn-success mt-2">
                    <i class="bi bi-whatsapp me-2"></i>
                    Chat WhatsApp
                </a>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="text-center">
            <p class="text-light mb-0">
                &copy; {{ date('Y') }}
                {{ $company->company_name ?? 'SAGATA GADGET' }}.
                All Rights Reserved.
            </p>
        </div>
    </div>
</footer>


<!-- TOMBOL WHATSAPP FLOATING -->
<a href="https://wa.me/6285776255919?text=Halo%20SAGATA%20GADGET%2C%20saya%20ingin%20bertanya%20tentang%20produk."
   target="_blank"
   class="whatsapp-float"
   title="Hubungi WhatsApp">

    <i class="bi bi-whatsapp"></i>
</a>

<style>
    .whatsapp-float {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 25px;
        right: 25px;
        background: #25D366;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        z-index: 9999;
        transition: 0.3s;
    }

    .whatsapp-float:hover {
        background: #128C7E;
        color: white;
        transform: scale(1.1);
    }
</style>

</body>
</html>
