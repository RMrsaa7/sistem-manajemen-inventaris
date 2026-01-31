@extends('layouts.app')

@section('content')
<a href="{{ route('sales.create') }}" class="btn btn-primary mb-3">
    + Tambah Penjualan
</a>

<table class="table table-bordered">
<tr>
    <th>No Pesanan</th>
    <th>Tanggal</th>
    <th>Penerima</th>
    <th>Total Qty</th>
    <th>Nilai</th>
</tr>
@foreach($sales as $sale)
<tr>
    <td>{{ $sale->no_pesanan }}</td>
    <td>{{ $sale->tanggal }}</td>
    <td>{{ $sale->penerima }}</td>
    <td>{{ $sale->total_qty }}</td>
    <td>{{ $sale->total_nilai }}</td>
</tr>
@endforeach
</table>
@endsection
