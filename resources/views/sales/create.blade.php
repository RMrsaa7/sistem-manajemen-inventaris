@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('sales.store') }}">
@csrf

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<div class="mb-3">
    <label>Penerima</label>
    <input type="text" name="penerima" class="form-control" required>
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