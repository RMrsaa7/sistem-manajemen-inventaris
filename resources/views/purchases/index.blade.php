@extends('layouts.app')

@section('content')
<a href="{{ route('purchases.create') }}" class="btn btn-primary mb-3">
    + Tambah Pembelian
</a>

<table class="table table-bordered">
<tr>
    <th>No Pembelian</th>
    <th>Tanggal</th>
    <th>Supplier</th>
    <th>Total Qty</th>
    <th>Total Nilai</th>
</tr>
@foreach($purchases as $purchase)
<tr>
    <td>{{ $purchase->no_pembelian }}</td>
    <td>{{ $purchase->tanggal }}</td>
    <td>{{ $purchase->supplier }}</td>
    <td>{{ $purchase->total_qty }}</td>
    <td>{{ $purchase->total_nilai }}</td>
</tr>
@endforeach
</table>
@endsection
