@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h4>Edit Produk</h4>
            <form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="title" value="{{ $product->title }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label>Ganti Foto (Opsional)</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                </div>
                <button class="btn btn-warning w-100 text-white">Update Produk</button>
            </form>
        </div>
    </div>
</div>
@endsection