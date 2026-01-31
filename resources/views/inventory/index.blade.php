@extends('layouts.app')

@section('content')
<h4>Posisi Stok</h4>

<table class="table table-bordered">
<tr>
    <th>Produk</th>
    <th>Stok</th>
    <th>Status</th>
</tr>
@foreach($products as $p)
<tr>
    <td>
        <a href="{{ route('inventory.show', $p->id) }}">
            {{ $p->nama_produk }}
        </a>
    </td>
    <td>{{ $p->stok }}</td>
    <td>
        @if($p->stok <= 5)
            <span class="badge bg-danger">Menipis</span>
        @else
            <span class="badge bg-success">Aman</span>
        @endif
    </td>
</tr>
@endforeach
</table>
@endsection
