<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin') | SAGATA GADGET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #14243a;
            --blue: #2563eb;
            --background: #f4f6fa;
            --muted: #8993a4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            font-family: "Segoe UI", Arial, sans-serif;
            color: #243247;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            min-height: 100vh;
            background: var(--navy);
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 5px 10px 30px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-label {
            color: #8493a8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.3px;
            padding: 12px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #c5cfdd;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: all .2s ease;
            border-left: 4px solid transparent;
        }

        /* MENU SAAT DIPILIH */
        .sidebar a.active {
            background: #2563eb;
            color: #ffffff;
            border-left: 4px solid #93c5fd;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .25);
        }

        .sidebar a.active i {
            color: #ffffff;
        }

        /* EFEK HOVER */
        .sidebar a:hover {
            background: #294568;
            color: #ffffff;
        }

        .sidebar i {
            font-size: 17px;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #edf0f4;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 32px;
        }

        .page-content {
            padding: 32px;
        }

        /* DASHBOARD CARD */
        .stat-card {
            background: white;
            border: 1px solid #edf0f4;
            border-radius: 13px;
            padding: 22px;
            height: 100%;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(20, 36, 58, .07);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 750;
            margin-top: 15px;
            color: #18283e;
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
        }

        .content-card {
            background: white;
            border: 1px solid #edf0f4;
            border-radius: 13px;
            padding: 24px;
        }

        /* LOGOUT */
        .logout-btn {
            background: #263c5b;
            border: 0;
            color: white;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: #dc3545;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .page-content {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        SAGATA <span>GADGET.</span>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i>
        Dashboard
    </a>

    <div class="menu-label">MANAJEMEN WEBSITE</div>

    <a href="{{ route('admin.company-profiles.index') }}"
       class="{{ request()->routeIs('admin.company-profiles.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        Profil Perusahaan
    </a>

    <a href="{{ route('admin.products.index') }}"
       class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <i class="bi bi-phone"></i>
        Produk Gadget
    </a>

    <a href="{{ route('admin.articles.index') }}"
       class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
        <i class="bi bi-newspaper"></i>
        Artikel & Berita
    </a>

    <a href="{{ route('admin.galleries.index') }}"
       class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
        <i class="bi bi-images"></i>
        Galeri
    </a>

    <div class="menu-label">LAINNYA</div>

    <a href="{{ route('admin.reports.index') }}"
       class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i>
        Laporan
    </a>

</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <span class="fw-semibold">Administrator</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-semibold small">
                    {{ session('admin_name') }}
                </div>

                <div class="text-secondary" style="font-size:11px">
                    Administrator
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn" type="submit">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <section class="page-content">
        @yield('content')
    </section>

</main>

</body>
</html>
