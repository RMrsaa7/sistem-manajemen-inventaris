<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::all();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $products = Product::all();
        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            $noPembelian = 'PB-' . date('Ymd') . '-' . rand(100,999);

            $purchase = Purchase::create([
                'no_pembelian' => $noPembelian,
                'tanggal' => now(),
                'supplier' => $request->supplier,
                'total_qty' => $request->qty,
                'total_nilai' => $request->qty * $request->harga
            ]);

            $product = Product::findOrFail($request->product_id);

            // tambah stok
            $product->stok += $request->qty;
            $product->save();

            PurchaseDetail::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product->id,
                'qty' => $request->qty,
                'harga' => $request->harga,
                'subtotal' => $request->qty * $request->harga
            ]);

            StockLog::create([
                'product_id' => $product->id,
                'tanggal' => now(),
                'no_transaksi' => $noPembelian,
                'sumber' => 'pembelian',
                'qty' => $request->qty,
                'sisa' => $product->stok,
                'keterangan' => 'Pembelian'
            ]);
        });

        return redirect()->route('purchases.index')
            ->with('success','Pembelian berhasil');
    }
}
