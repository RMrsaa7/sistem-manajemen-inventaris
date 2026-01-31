@extends('layouts.app')

@section('content')
<h4>Kronologi Stok - {{ $product->nama_produk }}</h4>

<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>No Transaksi</th>
    <th>Sumber</th>
    <th>Qty</th>
    <th>Sisa</th>
</tr>
@foreach($logs as $log)
<tr>
    <td>{{ $log->tanggal }}</td>
    <td>{{ $log->no_transaksi }}</td>
    <td>{{ ucfirst($log->sumber) }}</td>
    <td>{{ $log->qty }}</td>
    <td>{{ $log->sisa }}</td>
</tr>
@endforeach
</table>

<a href="{{ route('inventory.index') }}" class="btn btn-secondary">
    Kembali
</a>
@endsection
