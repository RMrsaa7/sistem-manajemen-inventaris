@extends('layouts.app')

@section('content')
<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Kode Produk</label>
        <input type="text" name="kode_produk"
               value="{{ $product->kode_produk }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
               value="{{ $product->nama_produk }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok"
               value="{{ $product->stok }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stok Minimum</label>
        <input type="number" name="stok_minimum"
               value="{{ $product->stok_minimum }}" class="form-control" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
