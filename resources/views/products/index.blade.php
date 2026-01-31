@extends('layouts.app')

@section('content')
<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
    + Tambah Produk
</a>

<table class="table table-bordered align-middle">
    <tr>
        <th>No</th>
        <th>Gambar</th> <!-- 🔹 KOLOM BARU -->
        <th>Kode</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Minimum</th>
        <th>Aksi</th>
    </tr>

    @foreach($products as $key => $product)
    <tr>
        <td>{{ $key + 1 }}</td>

        <!-- 🔹 TAMPIL GAMBAR -->
        <td class="text-center">
            @if($product->gambar)
                <img src="{{ asset('storage/'.$product->gambar) }}"
                     width="60" height="60"
                     style="object-fit: cover; border-radius: 6px;">
            @else
                <span class="text-muted">-</span>
            @endif
        </td>

        <td>{{ $product->kode_produk }}</td>
        <td>{{ $product->nama_produk }}</td>
        <td>{{ $product->category->name }}</td>
        <td>{{ $product->stok }}</td>
        <td>{{ $product->stok_minimum }}</td>
        <td>
            <a href="{{ route('products.edit', $product->id) }}"
               class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('products.destroy', $product->id) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
