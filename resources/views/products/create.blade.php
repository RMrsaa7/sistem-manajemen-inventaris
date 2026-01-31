@extends('layouts.app')

@section('content')
<form action="{{ route('products.store') }}" 
      method="POST" 
      enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control" required>
            <option value="">-- Pilih --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Kode Produk</label>
        <input type="text" name="kode_produk" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stok Awal</label>
        <input type="number" name="stok" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stok Minimum</label>
        <input type="number" name="stok_minimum" class="form-control" required>
    </div>

    <!-- 🔹 INPUT GAMBAR -->
    <div class="mb-3">
        <label>Gambar Produk</label>
        <input type="file" 
               name="gambar" 
               class="form-control"
               accept="image/*">
        <small class="text-muted">
            JPG / PNG, maksimal 2MB
        </small>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
