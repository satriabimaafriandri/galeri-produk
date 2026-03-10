@extends('layouts.app')

@section('content')
<style>
    .page-header {
        margin-bottom: 2rem;
    }

    .glass-card {
        background: white;
        border-radius: 24px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f1f5f9;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 20px;
        border: none;
    }

    .table tbody td {
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .product-title {
        color: #0f172a;
        font-weight: 600;
        font-size: 1rem;
    }

    .img-container {
        position: relative;
        width: 80px;
        height: 60px;
    }

    .product-img-modern {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }

    tr:hover .product-img-modern {
        transform: scale(1.1);
    }

    .btn-add {
        background: #0f172a;
        color: white;
        border-radius: 14px;
        padding: 12px 24px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: #334155;
        color: white;
        box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.3);
    }

    .btn-edit {
        background: #f1f5f9;
        color: #475569;
        border-radius: 10px;
        border: none;
        padding: 8px 16px;
        font-weight: 600;
    }

    .btn-edit:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
</style>

<div class="page-header d-flex justify-content-between align-items-end">
    <div>
        <h2 class="fw-bold text-navy-deep mb-1" style="font-family: 'Sora';">Inventory Management</h2>
        <p class="text-muted mb-0">Atur dan pantau ketersediaan produk Anda.</p>
    </div>
    <a href="/admin/products/create" class="btn btn-add shadow-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

<div class="glass-card mt-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="150">Produk</th>
                    <th>Detail Produk</th>
                    <th class="text-end">Aksi Terkelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>
                        <div class="img-container">
                            <img src="{{ asset('storage/'.$p->image) }}" class="product-img-modern shadow-sm border">
                        </div>
                    </td>
                    <td>
                        <div class="product-title">{{ $p->title }}</div>
                        <span class="badge bg-light text-navy-light border mt-1">Stok Tersedia</span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="/admin/products/{{ $p->id }}/edit" class="btn btn-edit">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>
                            <form action="/admin/products/{{ $p->id }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-link text-danger text-decoration-none fw-bold small" 
                                        onclick="return confirm('Hapus data secara permanen?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-5">
                        <img src="https://illustrations.popsy.co/slate/empty-box.svg" width="150" alt="empty" class="mb-3">
                        <h5 class="text-muted fw-light">Tidak ada data produk ditemukan.</h5>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Produk - Premium Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --navy-primary: #1a365d;
            --navy-secondary: #2c5282;
            --light-bg: #f7fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            color: #2d3748;
        }

        /* Navbar Styling */
        .navbar-navy {
            background-color: var(--navy-primary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link-custom {
            color: rgba(255,255,255,0.85);
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-link-custom:hover {
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-logout {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background-color: #e53e3e; /* Red for danger */
            border-color: #e53e3e;
            color: white;
        }

        /* Container adjustment */
        .main-content {
            min-height: 80vh;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-navy mb-5">
        <div class="container">
            <a class="navbar-brand text-white" href="/">
                <i class="bi bi-bag-check-fill text-info"></i>
                <span>Galeri Produk</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <li class="nav-item">
                                <a href="/admin/products" class="nav-link nav-link-custom me-2">
                                    <i class="bi bi-grid-1x2 me-1"></i> Dashboard Admin
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item ms-lg-3">
                            <form action="/logout" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-logout rounded-pill px-4 btn-sm shadow-sm d-flex align-items-center gap-2">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="/login" class="nav-link nav-link-custom">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container main-content">
        @yield('content')
    </main>

    <footer class="container py-5 text-center">
        <p class="text-muted small">© 2026 Galeri Produk Premium. Built with Elegance.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</div>
@endsection