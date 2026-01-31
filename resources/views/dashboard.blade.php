@extends('layouts.app')

@section('content')
<h4>Dashboard</h4>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-bg-danger">
            <div class="card-body">
                Stok Menipis <h3>{{ $stokMenipis }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-success">
            <div class="card-body">
                Barang Masuk Hari Ini <h3>{{ $barangMasukHariIni }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-warning">
            <div class="card-body">
                Barang Keluar Hari Ini <h3>{{ $barangKeluarHariIni }}</h3>
            </div>
        </div>
    </div>
</div>

<h5>Produk Terlaris</h5>
<table class="table table-bordered">
<tr>
    <th>Produk</th>
    <th>Qty Terjual</th>
</tr>
@foreach($terlaris as $t)
<tr>
     <td>{{ $t->nama_produk }}</td>
    <td>{{ $t->total }}</td>
</tr>
@endforeach
</table>

<footer class=" text-center text-muted mt-5 py-3">
    <div>
        © {{ date('Y') }} Sistem Manajemen Inventaris
    </div>
    <div>
        <a href="mailto:rdmarissalestari" class="text-decoration-none">
            Hubungi Kami
        </a>
        |
        <a href="{{ route('panduan') }}" class="text-decoration-none">
            Panduan Penggunaan
        </a>
    </div>
</footer>

@endsection
