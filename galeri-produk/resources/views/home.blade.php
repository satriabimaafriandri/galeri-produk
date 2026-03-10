@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Katalog Produk</h2>
    <p class="text-muted">Selamat datang di Galeri Produk. Silakan lihat koleksi kami.</p>
</div>

<div class="row">
    @forelse($products as $p)
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" alt="{{ $p->title }}" style="height: 200px; object-fit: cover;">
            
            <div class="card-body d-flex flex-column text-center">
                <h5 class="card-title fw-bold">{{ $p->title }}</h5>
                <a href="/product/{{ $p->id }}" class="btn btn-primary mt-auto">Lihat & Komentar</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <p class="text-muted">Belum ada produk yang ditambahkan oleh Admin.</p>
    </div>
    @endforelse
</div>
@endsection