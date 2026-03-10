@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top rounded" alt="{{ $product->title }}">
            <div class="card-body">
                <h3 class="fw-bold">{{ $product->title }}</h3>
                <p class="text-muted">{{ $product->description }}</p>
                <a href="/" class="btn btn-secondary btn-sm">&laquo; Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h4 class="fw-bold mb-3">Komentar ({{ $product->comments->count() }})</h4>
                
                <div class="border rounded p-3 mb-3 bg-light" style="max-height: 400px; overflow-y: auto;">
                    @forelse($product->comments as $c)
                        <div class="mb-3 border-bottom pb-2">
                            <strong class="text-primary">{{ $c->user->name }}</strong> 
                            @if($c->user->role == 'admin') 
                                <span class="badge bg-danger ms-1">Admin</span> 
                            @endif
                            <small class="text-muted d-block" style="font-size: 0.8rem;">{{ $c->created_at->diffForHumans() }}</small>
                            <p class="mb-0 mt-1">{{ $c->content }}</p>
                        </div>
                    @empty
                        <p class="text-muted text-center mb-0">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                    @endforelse
                </div>

                <form method="POST" action="/product/{{ $product->id }}/comment">
                    @csrf
                    <div class="mb-2">
                        <textarea name="content" class="form-control" rows="3" placeholder="Tulis komentar Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Komentar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection