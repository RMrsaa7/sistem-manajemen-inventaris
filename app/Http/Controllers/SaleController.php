<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;


class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::all();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::all();
        return view('sales.create', compact('products'));
    }

   public function store(Request $request)
{
    $product = Product::findOrFail($request->product_id);

    // ❌ CEK FORM SUBMISSION ILEGAL
    if ($request->qty > $product->stok) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Qty penjualan melebihi stok yang tersedia!');
    }

    DB::transaction(function () use ($request, $product) {

        $noPesanan = 'INV-' . date('Ymd') . '-' . rand(100,999);

        $sale = Sale::create([
            'no_pesanan' => $noPesanan,
            'tanggal' => now(),
            'penerima' => $request->penerima,
            'total_qty' => $request->qty,
            'total_nilai' => $request->qty * $request->harga
        ]);

        // kurangi stok (AMAN)
        $product->stok -= $request->qty;
        $product->save();

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'qty' => $request->qty,
            'harga' => $request->harga,
            'subtotal' => $request->qty * $request->harga
        ]);

        StockLog::create([
            'product_id' => $product->id,
            'tanggal' => now(),
            'no_transaksi' => $noPesanan,
            'sumber' => 'penjualan',
            'qty' => -$request->qty,
            'sisa' => $product->stok,
            'keterangan' => 'Penjualan'
        ]);
    });

    return redirect()->route('sales.index')
        ->with('success','Penjualan berhasil');
}

}
