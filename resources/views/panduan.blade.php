@extends('layouts.app')

@section('content')
<h4 class="mb-4">Panduan Penggunaan Aplikasi</h4>

<p>
Halaman ini berisi panduan singkat untuk membantu pengguna
dalam menggunakan Sistem Manajemen Inventaris.
</p>

<div class="list-group">
    <a href="#pembelian" class="list-group-item list-group-item-action">
        Cara Melakukan Pembelian (Barang Masuk)
    </a>
    <a href="#penjualan" class="list-group-item list-group-item-action">
        Cara Melakukan Penjualan (Barang Keluar)
    </a>
    <a href="#kronologi" class="list-group-item list-group-item-action">
        Cara Melihat Kronologi Stok
    </a>
</div>

<hr>

{{-- PEMBELIAN --}}
<h5 id="pembelian" class="mt-4">1. Cara Melakukan Pembelian (Barang Masuk)</h5>
<ol>
    <li>Pilih menu <strong>Pembelian</strong> pada sidebar.</li>
    <li>Klik tombol <strong>Tambah Pembelian</strong>.</li>
    <li>Masukkan nama supplier.</li>
    <li>Pilih produk yang akan dibeli.</li>
    <li>Masukkan jumlah (qty) dan harga pembelian.</li>
    <li>Klik tombol <strong>Simpan</strong>.</li>
</ol>
<p>
Setelah data disimpan, stok produk akan <strong>bertambah otomatis</strong>
dan tercatat pada kronologi stok.
</p>

<hr>

{{-- PENJUALAN --}}
<h5 id="penjualan" class="mt-4">2. Cara Melakukan Penjualan (Barang Keluar)</h5>
<ol>
    <li>Pilih menu <strong>Penjualan</strong>.</li>
    <li>Klik tombol <strong>Tambah Penjualan</strong>.</li>
    <li>Isi nama penerima.</li>
    <li>Pilih produk yang dijual.</li>
    <li>Masukkan jumlah (qty) dan harga jual.</li>
    <li>Sistem akan membuat <strong>nomor pesanan otomatis</strong>.</li>
    <li>Klik <strong>Simpan</strong>.</li>
</ol>
<p>
Setelah penjualan disimpan, stok produk akan <strong>berkurang</strong>
dan sistem akan mencatat transaksi ke kronologi stok.
</p>

<hr>

{{-- KRONOLOGI --}}
<h5 id="kronologi" class="mt-4">3. Cara Melihat Kronologi Stok</h5>
<ol>
    <li>Pilih menu <strong>Persediaan</strong>.</li>
    <li>Klik nama produk yang ingin dilihat.</li>
    <li>Sistem akan menampilkan riwayat pergerakan stok.</li>
</ol>

<p>
Pada halaman kronologi stok, pengguna dapat melihat:
</p>
<ul>
    <li>Tanggal transaksi</li>
    <li>Nomor transaksi</li>
    <li>Sumber transaksi (pembelian atau penjualan)</li>
    <li>Jumlah stok masuk atau keluar</li>
    <li>Sisa stok setelah transaksi</li>
</ul>

<a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
    Kembali
</a>
@endsection
