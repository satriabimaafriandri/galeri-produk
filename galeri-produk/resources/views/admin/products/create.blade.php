@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h4>Tambah Produk</h4>
            <form action="/admin/products" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label>Foto Produk</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Simpan Produk</button>
                <a href="/admin/products" class="btn btn-link w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection