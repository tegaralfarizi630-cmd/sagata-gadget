<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $article->title }} - SAGATA GADGET</title>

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

        .article-header {
            background: linear-gradient(120deg, #14243a, #2563eb);
            color: white;
            padding: 65px 0;
        }

        .article-header h1 {
            font-size: 38px;
            font-weight: 800;
            line-height: 1.3;
        }

        .article-header p {
            color: #dbeafe;
        }

        .article-container {
            max-width: 900px;
            margin: -35px auto 60px;
            position: relative;
            padding: 0 15px;
        }

        .article-card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(15,23,42,.07);
        }

        .article-image {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .article-content {
            font-size: 16px;
            line-height: 1.9;
            color: #475569;
            white-space: pre-line;
        }

        .article-date {
            color: #94a3b8;
            font-size: 14px;
        }

        .btn-back {
            background: #2563eb;
            color: white;
            padding: 11px 22px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back:hover {
            background: #1d4ed8;
            color: white;
        }

        footer {
            background: #14243a;
            color: #cbd5e1;
            padding: 30px 0;
        }

        @media(max-width: 768px) {
            .article-header h1 {
                font-size: 28px;
            }

            .article-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            SAGATA <span>GADGET.</span>
        </a>

        <a href="{{ route('home') }}#artikel"
           class="btn btn-outline-primary btn-sm">
            Kembali
        </a>
    </div>
</nav>

<section class="article-header">
    <div class="container">
        <div class="mb-3">
            <span class="badge bg-light text-primary">
                Artikel & Berita
            </span>
        </div>

        <h1>{{ $article->title }}</h1>

        <p class="mt-3 mb-0">
            <i class="bi bi-calendar3 me-2"></i>
            {{ $article->created_at->format('d F Y') }}
        </p>
    </div>
</section>

<div class="article-container">
    <div class="article-card">

        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}"
                 class="article-image"
                 alt="{{ $article->title }}">
        @endif

        <div class="article-content">
            {{ $article->content }}
        </div>

        <hr class="my-4">

        <a href="{{ route('home') }}#artikel" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali ke Artikel
        </a>

    </div>
</div>

<footer>
    <div class="container text-center">
        <h5 class="fw-bold text-white">SAGATA GADGET.</h5>
        <p class="small mb-0">
            © {{ date('Y') }} SAGATA GADGET. All Rights Reserved.
        </p>
    </div>
</footer>

</body>
</html>
