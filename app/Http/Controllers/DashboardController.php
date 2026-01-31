<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\SaleDetail;
use App\Models\StockLog;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stokMenipis = Product::where('stok','<=',5)->count();

        $barangMasukHariIni = StockLog::where('sumber','pembelian')
            ->whereDate('tanggal', Carbon::today())
            ->sum('qty');

        $barangKeluarHariIni = abs(
            StockLog::where('sumber','penjualan')
            ->whereDate('tanggal', Carbon::today())
            ->sum('qty')
        );

        $terlaris = SaleDetail::join('products', 'sale_details.product_id', '=', 'products.id')
        ->select(
        'products.nama_produk',
        DB::raw('SUM(sale_details.qty) as total')
        )
            ->groupBy('products.nama_produk')
            ->orderByDesc('total')
            ->take(5)
            ->get();


        return view('dashboard', compact(
            'stokMenipis',
            'barangMasukHariIni',
            'barangKeluarHariIni',
            'terlaris'
        ));
    }
}

