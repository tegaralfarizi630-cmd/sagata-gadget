<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $product->name }} | SAGATA GADGET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1e293b;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .navbar-brand {
            font-weight: 800;
            color: #14243a;
        }

        .navbar-brand span {
            color: #2563eb;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        .product-image {
            width: 100%;
            height: 400px;
            object-fit: contain;
            background: #f1f5f9;
            border-radius: 14px;
            padding: 15px;
        }

        .product-name {
            font-size: 32px;
            font-weight: 800;
            color: #14243a;
        }

        .price {
            font-size: 28px;
            font-weight: 800;
            color: #2563eb;
        }

        .info-item {
            padding: 14px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            padding: 12px 24px;
            border-radius: 9px;
        }

        footer {
            background: #14243a;
            color: #cbd5e1;
            padding: 25px;
            margin-top: 70px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container py-2">
        <a class="navbar-brand" href="{{ route('home') }}">
            SAGATA <span>GADGET.</span>
        </a>

        <a href="{{ route('home') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('home') }}" class="text-decoration-none text-secondary">
            Beranda
        </a>
        <span class="text-secondary"> / Detail Produk</span>
    </div>

    <div class="detail-card">
        <div class="row g-5 align-items-center">

            <div class="col-lg-6">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="product-image"
                         alt="{{ $product->name }}">
                @else
                    <div class="product-image d-flex align-items-center justify-content-center">
                        <i class="bi bi-phone display-1 text-secondary"></i>
                    </div>
                @endif
            </div>

            <div class="col-lg-6">

                <span class="badge bg-primary mb-3">
                    {{ $product->category }}
                </span>

                <h1 class="product-name">
                    {{ $product->name }}
                </h1>

                <div class="price mt-3">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="info-item mt-4">
                    <strong>Status Produk</strong>
                    <div class="mt-1">
                        @if($product->status == 'Tersedia')
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <strong>Stok Produk</strong>
                    <p class="mb-0 mt-1 text-secondary">
                        {{ $product->stock }} unit
                    </p>
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold">Deskripsi Produk</h5>

                    <p class="text-secondary" style="line-height: 1.8">
                        {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                    </p>
                </div>

                <a href="{{ route('home') }}#produk"
                   class="btn btn-primary mt-3">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali ke Koleksi
                </a>

            </div>
        </div>
    </div>

</div>

<footer>
    <div class="container text-center">
        <strong>SAGATA GADGET.</strong>
        <p class="small mb-0 mt-2">
            © {{ date('Y') }} SAGATA GADGET. All Rights Reserved.
        </p>
    </div>
</footer>

</body>
</html>
