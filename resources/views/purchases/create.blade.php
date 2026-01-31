@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('purchases.store') }}">
@csrf

<div class="mb-3">
    <label>Supplier</label>
    <input type="text" name="supplier" class="form-control" required>
</div>

<div class="mb-3">
    <label>Produk</label>
    <select name="product_id" class="form-control" required>
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->nama_produk }} (Stok: {{ $product->stok }})
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Qty</label>
    <input type="number" name="qty" class="form-control" required>
</div>

<div class="mb-3">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" required>
</div>

<button class="btn btn-success">Simpan</button>
</form>
@endsection
