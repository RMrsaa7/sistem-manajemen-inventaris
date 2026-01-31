<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\StockLog;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('inventory.index', compact('products'));
    }

    public function show(Product $product)
    {
        $logs = StockLog::where('product_id', $product->id)
                    ->orderBy('tanggal','desc')
                    ->get();

        return view('inventory.show', compact('product','logs'));
    }
}

