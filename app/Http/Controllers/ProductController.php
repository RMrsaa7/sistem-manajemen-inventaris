<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required',
        'kode_produk' => 'required|unique:products',
        'nama_produk' => 'required',
        'stok' => 'required|integer',
        'stok_minimum' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $gambarPath = null;

    if ($request->hasFile('gambar')) {
        $gambarPath = $request->file('gambar')
                              ->store('produk', 'public');
    }

    Product::create([
        'category_id' => $request->category_id,
        'kode_produk' => $request->kode_produk,
        'nama_produk' => $request->nama_produk,
        'stok' => $request->stok,
        'stok_minimum' => $request->stok_minimum,
        'gambar' => $gambarPath
    ]);

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan');
}


    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

public function update(Request $request, Product $product)
{
    $request->validate([
        'category_id' => 'required',
        'kode_produk' => 'required|unique:products,kode_produk,' . $product->id,
        'nama_produk' => 'required',
        'stok' => 'required|integer',
        'stok_minimum' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->only([
        'category_id',
        'kode_produk',
        'nama_produk',
        'stok',
        'stok_minimum'
    ]);

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')
                                  ->store('produk', 'public');
    }

    $product->update($data);

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil diupdate');
}

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
