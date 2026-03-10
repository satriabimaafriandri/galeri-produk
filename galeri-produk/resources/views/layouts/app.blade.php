<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Produk | Premium System</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --navy-deep: #0f172a;
            --navy-light: #1e293b;
            --accent-blue: #38bdf8;
            --soft-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--soft-bg);
            color: #334155;
            overflow-x: hidden;
        }

        /* Modern Navbar */
        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            padding: 18px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-brand {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            letter-spacing: -1px;
            color: var(--accent-blue) !important;
        }

        .nav-link {
            font-weight: 500;
            color: rgba(255,255,255,0.7) !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--accent-blue) !important;
        }

        .btn-logout-custom {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            padding: 8px 20px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-logout-custom:hover {
            background: #ef4444;
            color: white;
        }

        /* Container Spacing */
        .content-wrapper {
            padding-top: 60px;
            padding-bottom: 100px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <div class="bg-primary rounded-3 p-1 d-inline-block">
                <i class="bi bi-layers-half text-white fs-4"></i>
            </div>
            <span>Galeri Produk</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            @auth
                @if(auth()->user()->role == 'admin')
                    <a href="/admin/products" class="nav-link d-none d-md-block">Admin</a>
                @endif
                <form action="/logout" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-logout-custom btn-sm">
                        Logout <i class="bi bi-box-arrow-right ms-1"></i>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container content-wrapper">
    @yield('content')
</div>

<footer class="text-center py-4 border-top bg-white">
    <p class="text-muted small mb-0">© 2026 Management System — High Performance Dashboard</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>